<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InstagramAccount;
use App\Models\InstagramEvent;
use App\Models\InstagramRule;
use App\Support\InstagramApi;
use App\Support\InstagramAnalytics;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Throwable;

class InstagramController extends Controller
{
    private function account(): ?InstagramAccount { return InstagramAccount::first(); }

    private function csrf(Request $request): void
    {
        // The existing admin routes are globally excluded from Laravel CSRF middleware.
        abort_unless(hash_equals((string) $request->session()->token(), (string) $request->input('_token')), 419);
    }

    public function dashboard(Request $request, InstagramApi $api)
    {
        $account = $this->account();
        if ($request->query('tab') === 'analytics') {
            return view('admin.instagram.analytics', compact('account'));
        }
        $rules = $account ? InstagramRule::where('instagram_account_id', $account->id)->latest()->get() : collect();
        $events = $account ? InstagramEvent::where('instagram_account_id', $account->id)->latest()->limit(30)->get() : collect();
        $counts = $account ? InstagramEvent::where('instagram_account_id', $account->id)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status') : collect();
        return view('admin.instagram.index', compact('account', 'rules', 'events', 'counts', 'api'));
    }

    public function connect(Request $request, InstagramApi $api)
    {
        $this->csrf($request);
        abort_unless($api->configured(), 503);
        $state = Str::random(64);
        $request->session()->put('instagram_oauth_state', $state);
        return redirect()->away($api->authorizationUrl($state));
    }

    public function callback(Request $request, InstagramApi $api)
    {
        $state = $request->session()->pull('instagram_oauth_state');
        if (!is_string($state) || !hash_equals($state, (string) $request->query('state'))) { abort(403); }
        if (!$request->filled('code')) { return $this->back('error', 'لم يتم منح صلاحية ربط الحساب.'); }
        try {
            $data = $api->exchange((string) $request->query('code'));
            $account = $this->account();
            if ($account && $account->instagram_id !== $data['instagram_id']) {
                return $this->back('error', 'افصلي الحساب الحالي قبل ربط حساب آخر.');
            }
            $account = InstagramAccount::updateOrCreate(['instagram_id' => $data['instagram_id']], $data + ['enabled' => false, 'subscribed' => false]);
            $api->subscribe($account);
            $account->update(['subscribed' => true]);
            return $this->back('success', 'تم ربط الحساب. اختاري القواعد ثم فعّلي الأتمتة.');
        } catch (Throwable) {
            return $this->back('error', 'لم يكتمل الربط أو اشتراك Webhook. راجعي صلاحيات Meta وإعدادات التطبيق.');
        }
    }

    public function accountAction(Request $request, InstagramApi $api)
    {
        $this->csrf($request);
        if ($request->input('action') === 'import_token') {
            return $this->importToken($request, $api);
        }
        $action = $request->validate(['action' => 'required|in:subscribe,refresh,toggle,disconnect'])['action'];
        $account = $this->account();
        abort_unless($account, 404);
        try {
            if ($action === 'disconnect') {
                $account->delete();
                return $this->back('success', 'تم فصل الحساب محليًا وحذف قواعده وسجلّه.');
            }
            if ($action === 'refresh') { $api->refresh($account); }
            if ($action === 'subscribe') { $api->subscribe($account); $account->update(['subscribed' => true]); }
            if ($action === 'toggle') {
                if (!$account->enabled && (!$api->configured() || !$account->subscribed || $account->tokenExpired())) {
                    return $this->back('error', 'تأكدي من جاهزية الربط والاشتراك وانتهاء صلاحية الرمز قبل التفعيل.');
                }
                $account->update(['enabled' => !$account->enabled]);
            }
            return $this->back('success', 'تم تحديث حالة الحساب.');
        } catch (Throwable) { return $this->back('error', 'تعذر تحديث الحساب من Meta.'); }
    }

    private function importToken(Request $request, InstagramApi $api)
    {
        // Do not use validation that flashes old input: the secret must never enter the session.
        $input = $request->input('access_token');
        $token = is_string($input) ? trim($input) : '';
        if (!preg_match('/\A[\x21-\x7e]{20,4096}\z/D', $token)) {
            return $this->back('error', 'أدخلي رمز الوصول كاملاً من Meta. لم يتم تغيير الربط الحالي.');
        }
        $existing = $this->account();
        if ($existing && $existing->instagram_id !== (string) config('services.instagram.expected_account_id')) {
            return $this->back('error', 'الحساب الحالي لا يطابق الحساب المحدد في الإعدادات. لم يتم تغييره.');
        }
        try {
            $data = $api->inspectUnifiedToken($token);
            InstagramAccount::updateOrCreate(['instagram_id' => $data['instagram_id']], $data + ['enabled' => false, 'subscribed' => true]);
            return $this->back('success', 'تم التحقق من الرمز والحساب والمنشورات والاشتراك، وحفظ الرمز مشفراً. الأتمتة متوقفة لحين الاختبار.');
        } catch (Throwable $e) {
            $message = match ($e->getMessage()) {
                'manual_config' => 'إعدادات Unified Login غير مكتملة.',
                'manual_token' => 'الرمز غير صالح أو صادر لتطبيق آخر أو انتهت صلاحيته.',
                'manual_scopes' => 'الرمز لا يتضمن صلاحيات Instagram الأساسية والتعليقات والرسائل.',
                'manual_account' => 'الرمز لا يتيح الوصول إلى حساب Instagram المطلوب.',
                default => 'تعذر فحص الرمز أو تحميل المنشورات أو تأكيد اشتراك الأحداث من Meta.',
            };
            // Only numeric Meta diagnostic codes are safe to show. Never display the exception or token.
            if ($e instanceof \Illuminate\Http\Client\RequestException) {
                $code = $e->response->json('error.code');
                $subcode = $e->response->json('error.error_subcode');
                if (is_int($code)) { $message .= ' (Meta: '.$code.(is_int($subcode) ? '/'.$subcode : '').')'; }
            }
            return $this->back('error', $message.' لم يتم حفظ الرمز أو تغيير الربط الحالي.');
        }
    }

    public function media(Request $request, InstagramApi $api, InstagramAnalytics $analytics)
    {
        $account = $this->account();
        abort_unless($account && !$account->tokenExpired(), 409);
        if ($request->has('analytics')) {
            $kind = $request->query('analytics');
            $days = $request->query('days', '7');
            abort_unless(in_array($days, ['7', '30'], true) && in_array($kind, ['profile','overview','engagement','trend','growth','reach_audience','country','age','gender','media','item'], true), 422);
            $id = $request->query('id', '');
            if ($kind === 'item') { abort_unless(is_string($id) && preg_match('/\A[0-9]{1,64}\z/D', $id), 422); }
            try {
                $data = match ($kind) {
                    'profile' => $analytics->profile($account),
                    'overview', 'engagement' => $analytics->overview($account, (int) $days, $kind === 'engagement'),
                    'trend' => $analytics->trend($account, (int) $days),
                    'media' => $analytics->media($account),
                    'item' => $analytics->item($account, $id),
                    default => $analytics->breakdown($account, (int) $days, $kind),
                };
                if ($kind === 'item' && $data === null) { return response()->json(['status'=>'not_found'], 404); }
                return response()->json(['data'=>$data,'fetched_at'=>now()->toIso8601String()])->header('Cache-Control','no-store');
            } catch (Throwable $e) {
                $code = $e instanceof \Illuminate\Http\Client\RequestException ? $e->response->json('error.code') : null;
                return response()->json(['status'=>'unavailable','meta_code'=>is_int($code) ? $code : null], 502)->header('Cache-Control','no-store');
            }
        }
        try { return response()->json(['data' => $api->media($account)]); }
        catch (Throwable) { return response()->json(['message' => 'تعذر تحميل المنشورات من Instagram.'], 502); }
    }

    public function saveRule(Request $request, InstagramApi $api, ?InstagramRule $rule = null)
    {
        $this->csrf($request);
        $account = $this->account();
        abort_unless($account, 409);
        if ($rule) { abort_unless($rule->instagram_account_id === $account->id, 404); }
        $data = $request->validate([
            'name' => 'required|string|max:100', 'trigger' => 'required|in:comment,message',
            'media_id' => 'required_if:trigger,comment|nullable|string|regex:/^[0-9]+$/|max:64',
            'keyword' => 'required|string|max:100', 'private_reply' => 'required|string|max:1000',
            'public_reply' => 'nullable|string|max:500', 'enabled' => 'nullable|boolean',
        ]);
        if ($data['trigger'] === 'message') { $data['media_id'] = null; $data['public_reply'] = null; }
        if ($data['trigger'] === 'comment' && (!$rule || $rule->media_id !== $data['media_id'])) {
            try {
                abort_unless(collect($api->media($account))->contains(fn ($m) => (string) $m['id'] === $data['media_id']), 422);
            } catch (Throwable) { return $this->back('error', 'اختاري منشورًا تابعًا للحساب من القائمة.'); }
        }
        $data['enabled'] = $request->boolean('enabled');
        $data['instagram_account_id'] = $account->id;
        if ($rule) { $rule->update($data); } else { InstagramRule::create($data); }
        return $this->back('success', 'تم حفظ قاعدة الرد.');
    }

    public function ruleAction(Request $request, InstagramRule $rule)
    {
        $this->csrf($request);
        abort_unless($this->account()?->id === $rule->instagram_account_id, 404);
        $action = $request->validate(['action' => 'required|in:toggle,delete'])['action'];
        if ($action === 'delete') { $rule->delete(); } else { $rule->update(['enabled' => !$rule->enabled]); }
        return $this->back('success', 'تم تحديث القاعدة.');
    }

    private function back(string $status, string $message) { return redirect()->route('admin.instagram.index')->with($status, $message); }
}
