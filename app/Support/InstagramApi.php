<?php

namespace App\Support;

use App\Models\InstagramAccount;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class InstagramApi
{
    public const SCOPES = 'instagram_business_basic,instagram_business_manage_comments,instagram_business_manage_messages,instagram_business_manage_insights';

    public function configured(): bool
    {
        return filled(config('services.instagram.app_id')) && filled(config('services.instagram.app_secret'))
            && filled(config('services.instagram.verify_token')) && filled($this->webhookSecret())
            && (!$this->unified() || filled(config('services.instagram.expected_account_id')));
    }

    public function unified(): bool
    {
        return filled(config('services.instagram.login_config_id'));
    }

    public function webhookSecret(): string
    {
        return (string) (config('services.instagram.webhook_secret') ?: ($this->unified() ? config('services.instagram.app_secret') : ''));
    }

    public function redirectUri(): string
    {
        return config('services.instagram.redirect_uri') ?: route('admin.instagram.callback');
    }

    public function authorizationUrl(string $state): string
    {
        if ($this->unified()) {
            return 'https://www.facebook.com/dialog/oauth?'.http_build_query([
                'client_id' => config('services.instagram.app_id'), 'config_id' => config('services.instagram.login_config_id'),
                'display' => 'popup', 'override_default_response_type' => 'true',
                'redirect_uri' => $this->redirectUri(), 'response_type' => 'code', 'state' => $state, 'prompt' => 'login',
            ], '', '&', PHP_QUERY_RFC3986);
        }
        return 'https://www.instagram.com/oauth/authorize?'.http_build_query([
            'client_id' => config('services.instagram.app_id'), 'redirect_uri' => $this->redirectUri(),
            'response_type' => 'code', 'scope' => self::SCOPES, 'state' => $state,
        ], '', '&', PHP_QUERY_RFC3986);
    }

    private function base(?InstagramAccount $account = null): string
    {
        $unified = $account ? $account->usesUnifiedLogin() : $this->unified();
        return ($unified ? 'https://graph.facebook.com/' : 'https://graph.instagram.com/').config('services.instagram.version');
    }

    public function exchange(string $code): array
    {
        if ($this->unified()) {
            return $this->exchangeUnified($code);
        }
        $short = Http::asForm()->timeout(12)->post('https://api.instagram.com/oauth/access_token', [
            'client_id' => config('services.instagram.app_id'), 'client_secret' => config('services.instagram.app_secret'),
            'grant_type' => 'authorization_code', 'redirect_uri' => $this->redirectUri(), 'code' => $code,
        ])->throw()->json();
        $shortToken = $short['access_token'] ?? data_get($short, 'data.0.access_token');
        if (!is_string($shortToken)) { throw new RuntimeException('Missing access token'); }
        $long = Http::timeout(12)->get('https://graph.instagram.com/access_token', [
            'grant_type' => 'ig_exchange_token', 'client_secret' => config('services.instagram.app_secret'), 'access_token' => $shortToken,
        ])->throw()->json();
        $token = $long['access_token'] ?? null;
        if (!is_string($token) || empty($long['expires_in'])) { throw new RuntimeException('Missing long-lived access token'); }
        $me = Http::withToken($token)->timeout(10)->get($this->base().'/me', ['fields' => 'user_id,username'])->throw()->json();
        if (empty($me['user_id']) || empty($me['username'])) { throw new RuntimeException('Missing account details'); }
        return ['instagram_id' => (string) $me['user_id'], 'username' => $me['username'],
            'access_token' => $token, 'expires_at' => now()->addSeconds((int) $long['expires_in']), 'login_mode' => 'instagram'];
    }

    private function exchangeUnified(string $code): array
    {
        $result = Http::timeout(12)->get($this->base().'/oauth/access_token', [
            'client_id' => config('services.instagram.app_id'), 'client_secret' => config('services.instagram.app_secret'),
            'redirect_uri' => $this->redirectUri(), 'code' => $code,
        ])->throw()->json();
        $token = $result['access_token'] ?? null;
        if (!is_string($token) || $token === '') { throw new RuntimeException('Missing system user token'); }
        $expected = (string) config('services.instagram.expected_account_id');
        $accounts = Http::withToken($token)->timeout(10)->get($this->base().'/me/assigned_instagram_accounts', [
            'fields' => 'id,username', 'limit' => 100,
        ])->throw()->json('data') ?? [];
        $account = collect($accounts)->first(fn ($item) => (string) ($item['id'] ?? '') === $expected && filled($item['username'] ?? null));
        if (!$account || $expected === '') { throw new RuntimeException('Intended Instagram account not assigned'); }
        $expires = (int) ($result['expires_in'] ?? 0);
        return ['instagram_id' => $expected, 'username' => $account['username'], 'access_token' => $token,
            'expires_at' => $expires > 0 ? now()->addSeconds($expires) : null, 'login_mode' => 'unified'];
    }

    /** Check a manually generated Unified Login token before replacing any stored credential. */
    public function inspectUnifiedToken(string $token): array
    {
        $expected = (string) config('services.instagram.expected_account_id');
        if (!$this->unified() || !$this->configured() || $expected === '') {
            throw new RuntimeException('manual_config');
        }
        $appId = (string) config('services.instagram.app_id');
        $appToken = $appId.'|'.config('services.instagram.app_secret');
        $debug = Http::withToken($appToken)->timeout(10)->get($this->base().'/debug_token', [
            'input_token' => $token,
        ])->throw()->json('data');
        if (!is_array($debug) || ($debug['is_valid'] ?? false) !== true || (string) ($debug['app_id'] ?? '') !== $appId) {
            throw new RuntimeException('manual_token');
        }
        $scopes = $debug['scopes'] ?? [];
        if (!is_array($scopes) || array_diff(['instagram_basic', 'instagram_manage_comments', 'instagram_manage_messages'], $scopes)) {
            throw new RuntimeException('manual_scopes');
        }
        $deadlines = array_filter([(int) ($debug['expires_at'] ?? 0), (int) ($debug['data_access_expires_at'] ?? 0)], fn ($time) => $time > 0);
        $expires = $deadlines ? min($deadlines) : null;
        if ($expires !== null && $expires <= now()->timestamp) { throw new RuntimeException('manual_token'); }

        // Validate access to the specific configured account and media before storing the token.
        $profile = Http::withToken($token)->timeout(10)->get($this->base().'/'.$expected, [
            'fields' => 'id,username',
        ])->throw()->json();
        if ((string) ($profile['id'] ?? '') !== $expected || !filled($profile['username'] ?? null)) {
            throw new RuntimeException('manual_account');
        }
        $data = ['instagram_id' => $expected, 'username' => $profile['username'], 'access_token' => $token,
            'expires_at' => $expires !== null ? now()->setTimestamp($expires) : null, 'login_mode' => 'unified'];
        $candidate = new InstagramAccount($data);
        $this->media($candidate);
        $this->subscribe($candidate);
        return $data;
    }

    public function subscribe(InstagramAccount $account): void
    {
        $result = Http::withToken($account->access_token)->timeout(10)->post($this->base($account).'/'.$account->instagram_id.'/subscribed_apps', [
            'subscribed_fields' => 'comments,messages',
        ])->throw()->json();
        if (($result['success'] ?? false) !== true) { throw new RuntimeException('Subscription not confirmed'); }
    }

    public function media(InstagramAccount $account): array
    {
        return Http::withToken($account->access_token)->timeout(8)->get($this->base($account).'/'.$account->instagram_id.'/media', [
            'fields' => 'id,caption,media_type,media_product_type,permalink,timestamp', 'limit' => 50,
        ])->throw()->json('data') ?? [];
    }

    public function reelInsights(InstagramAccount $account): array
    {
        $all = $this->media($account);
        $reels = array_slice(array_values(array_filter($all, fn ($item) => ($item['media_product_type'] ?? '') === 'REELS')), 0, 6);
        $metrics = ['views', 'reach', 'likes', 'comments', 'saved', 'shares', 'total_interactions', 'ig_reels_avg_watch_time', 'reels_skip_rate'];
        $items = [];
        foreach ($reels as $reel) {
            $values = array_fill_keys($metrics, null);
            $status = 'available';
            try {
                $endpoint = $this->base($account).'/'.$reel['id'].'/insights';
                $response = Http::withToken($account->access_token)->timeout(3)->get($endpoint, ['metric' => implode(',', $metrics)]);
                // Some accounts do not expose the watch-time/skip-rate metrics. Preserve core insights.
                if (!$response->successful()) {
                    $response = Http::withToken($account->access_token)->timeout(3)->get($endpoint, ['metric' => 'views,reach,likes,comments,saved,shares,total_interactions']);
                }
                foreach ($response->throw()->json('data') ?? [] as $metric) {
                    $name = $metric['name'] ?? '';
                    $value = data_get($metric, 'values.0.value');
                    if (array_key_exists($name, $values) && is_numeric($value) && $value >= 0) {
                        $values[$name] = $value + 0;
                    }
                }
                if (count(array_filter($values, fn ($value) => $value !== null)) === 0) { $status = 'unavailable'; }
            } catch (\Throwable) { $status = 'unavailable'; }
            $items[] = [
                'id' => (string) $reel['id'], 'caption' => mb_substr((string) ($reel['caption'] ?? ''), 0, 1000),
                'permalink' => $reel['permalink'] ?? null, 'timestamp' => $reel['timestamp'] ?? null,
                'metrics' => $values, 'status' => $status,
            ];
        }
        return $items;
    }

    public function refresh(InstagramAccount $account): void
    {
        if ($account->usesUnifiedLogin()) {
            $me = Http::withToken($account->access_token)->timeout(10)->get($this->base($account).'/'.$account->instagram_id, [
                'fields' => 'id,username',
            ])->throw()->json();
            if ((string) ($me['id'] ?? '') !== $account->instagram_id) { throw new RuntimeException('Account access not confirmed'); }
            return;
        }
        $result = Http::timeout(10)->get('https://graph.instagram.com/refresh_access_token', [
            'grant_type' => 'ig_refresh_token', 'access_token' => $account->access_token,
        ])->throw()->json();
        if (empty($result['access_token']) || empty($result['expires_in'])) { throw new RuntimeException('Token refresh not confirmed'); }
        $account->update(['access_token' => $result['access_token'], 'expires_at' => now()->addSeconds((int) $result['expires_in'])]);
    }

    public function send(InstagramAccount $account, array $recipient, string $text): void
    {
        $result = Http::withToken($account->access_token)->timeout(5)->post($this->base($account).'/'.$account->instagram_id.'/messages', [
            'recipient' => $recipient, 'message' => ['text' => $text],
        ])->throw()->json();
        if (empty($result['message_id'])) { throw new RuntimeException('Message not confirmed'); }
    }

    public function replyToComment(InstagramAccount $account, string $commentId, string $text): void
    {
        $result = Http::withToken($account->access_token)->timeout(5)->post($this->base($account).'/'.$commentId.'/replies', ['message' => $text])->throw()->json();
        if (empty($result['id'])) { throw new RuntimeException('Comment reply not confirmed'); }
    }
}
