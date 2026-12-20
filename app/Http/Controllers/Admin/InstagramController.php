<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InstagramAccount;
use App\Models\InstagramEvent;
use App\Models\InstagramRule;
use App\Support\InstagramApi;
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

    public function dashboard(InstagramApi $api)
    {
        $account = $this->account();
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
                if (!$account->enabled && (!$api->configured() || !$account->subscribed || $account->expires_at->isPast())) {
                    return $this->back('error', 'تأكدي من جاهزية الربط والاشتراك وانتهاء صلاحية الرمز قبل التفعيل.');
                }
                $account->update(['enabled' => !$account->enabled]);
            }
            return $this->back('success', 'تم تحديث حالة الحساب.');
        } catch (Throwable) { return $this->back('error', 'تعذر تحديث الحساب من Meta.'); }
    }

    public function media(InstagramApi $api)
    {
        $account = $this->account();
        abort_unless($account && !$account->expires_at->isPast(), 409);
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
