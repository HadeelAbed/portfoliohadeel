<?php

namespace App\Http\Controllers;

use App\Models\InstagramAccount;
use App\Models\InstagramEvent;
use App\Models\InstagramRule;
use App\Support\InstagramApi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class InstagramWebhookController extends Controller
{
    public function verify(Request $request)
    {
        $get = fn ($key) => $request->query('hub.'.$key, $request->query('hub_'.$key));
        $token = (string) config('services.instagram.verify_token');
        abort_unless($token !== '' && $get('mode') === 'subscribe' && hash_equals($token, (string) $get('verify_token')), 403);
        return response((string) $get('challenge'), 200)->header('Content-Type', 'text/plain');
    }

    public function receive(Request $request, InstagramApi $api)
    {
        $secret = (string) config('services.instagram.webhook_secret');
        $signature = 'sha256='.hash_hmac('sha256', $request->getContent(), $secret);
        abort_unless($secret !== '' && hash_equals($signature, (string) $request->header('X-Hub-Signature-256')), 403);
        if ($request->input('object') !== 'instagram') { return response('OK'); }
        foreach ($request->input('entry', []) as $entry) {
            $account = InstagramAccount::where('instagram_id', (string) ($entry['id'] ?? ''))->where('enabled', true)->where('subscribed', true)->first();
            if (!$account || $account->expires_at->isPast()) { continue; }
            foreach ($entry['changes'] ?? [] as $change) {
                if (($change['field'] ?? '') !== 'comments') { continue; }
                $v = $change['value'] ?? [];
                $id = (string) ($v['id'] ?? ''); $sender = (string) data_get($v, 'from.id', '');
                if ($id === '' || $sender === '' || $sender === $account->instagram_id || strcasecmp((string) data_get($v, 'from.username', ''), $account->username) === 0) { continue; }
                $this->handleEvent($api, $account, 'comment', $id, (string) ($v['text'] ?? ''), (string) data_get($v, 'media.id', ''), $sender);
            }
            foreach ($entry['messaging'] ?? [] as $event) {
                $id = (string) data_get($event, 'message.mid', ''); $sender = (string) data_get($event, 'sender.id', '');
                if ($id === '' || $sender === '' || $sender === $account->instagram_id || data_get($event, 'message.is_echo') || data_get($event, 'message.is_self')) { continue; }
                if ((string) data_get($event, 'recipient.id', '') !== $account->instagram_id) { continue; }
                $timestamp = (int) ($event['timestamp'] ?? 0);
                if ($timestamp > 0 && $timestamp / 1000 < now()->subHours(24)->timestamp) { continue; }
                $this->handleEvent($api, $account, 'message', $id, (string) data_get($event, 'message.text', ''), null, $sender);
            }
        }
        return response('OK');
    }

    private function normalize(string $text): string
    {
        $text = mb_strtolower(strtr($text, ['أ'=>'ا','إ'=>'ا','آ'=>'ا','ى'=>'ي','ـ'=>'']));
        return trim(preg_replace('/[\x{064B}-\x{065F}\x{0670}]/u', '', $text));
    }

    private function handleEvent(InstagramApi $api, InstagramAccount $account, string $trigger, string $id, string $text, ?string $mediaId, string $sender): void
    {
        if (trim($text) === '') { return; }
        $query = InstagramRule::where('instagram_account_id', $account->id)->where('enabled', true)->where('trigger', $trigger)->orderBy('id');
        if ($trigger === 'comment') { $query->where('media_id', $mediaId); }
        $normalized = $this->normalize($text);
        $rule = $query->get()->first(function ($rule) use ($normalized) {
            $keyword = $this->normalize($rule->keyword);
            return $keyword !== '' && preg_match('/(?<![\p{L}\p{N}])'.preg_quote($keyword, '/').'(?![\p{L}\p{N}])/u', $normalized);
        });
        if (!$rule) { return; }
        $key = hash('sha256', $account->instagram_id.':'.$trigger.':'.$id);
        // Reserve once before sending; duplicates and concurrent webhook deliveries cannot send twice.
        $created = DB::table('instagram_events')->insertOrIgnore(['instagram_account_id'=>$account->id, 'instagram_rule_id'=>$rule->id,
            'event_key'=>$key, 'trigger'=>$trigger, 'status'=>'processing', 'created_at'=>now(), 'updated_at'=>now()]);
        if (!$created) { return; }
        try {
            $api->send($account, $trigger === 'comment' ? ['comment_id'=>$id] : ['id'=>$sender], $rule->private_reply);
            InstagramEvent::where('event_key', $key)->update(['status'=>'sent']);
        } catch (Throwable) {
            InstagramEvent::where('event_key', $key)->update(['status'=>'failed', 'detail'=>'private_reply_not_confirmed']);
            return;
        }
        if ($trigger === 'comment' && filled($rule->public_reply)) {
            try { $api->replyToComment($account, $id, $rule->public_reply); }
            catch (Throwable) { InstagramEvent::where('event_key', $key)->update(['status'=>'partial', 'detail'=>'public_reply_not_confirmed']); }
        }
    }
}
