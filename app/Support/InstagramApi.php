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
            && filled(config('services.instagram.verify_token')) && filled(config('services.instagram.webhook_secret'));
    }

    public function redirectUri(): string
    {
        return config('services.instagram.redirect_uri') ?: route('admin.instagram.callback');
    }

    public function authorizationUrl(string $state): string
    {
        return 'https://www.instagram.com/oauth/authorize?'.http_build_query([
            'client_id' => config('services.instagram.app_id'), 'redirect_uri' => $this->redirectUri(),
            'response_type' => 'code', 'scope' => self::SCOPES, 'state' => $state,
        ], '', '&', PHP_QUERY_RFC3986);
    }

    private function base(): string
    {
        return 'https://graph.instagram.com/'.config('services.instagram.version');
    }

    public function exchange(string $code): array
    {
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
            'access_token' => $token, 'expires_at' => now()->addSeconds((int) $long['expires_in'])];
    }

    public function subscribe(InstagramAccount $account): void
    {
        $result = Http::withToken($account->access_token)->timeout(10)->post($this->base().'/'.$account->instagram_id.'/subscribed_apps', [
            'subscribed_fields' => 'comments,messages',
        ])->throw()->json();
        if (($result['success'] ?? false) !== true) { throw new RuntimeException('Subscription not confirmed'); }
    }

    public function media(InstagramAccount $account): array
    {
        return Http::withToken($account->access_token)->timeout(8)->get($this->base().'/'.$account->instagram_id.'/media', [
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
                $endpoint = $this->base().'/'.$reel['id'].'/insights';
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
        $result = Http::timeout(10)->get('https://graph.instagram.com/refresh_access_token', [
            'grant_type' => 'ig_refresh_token', 'access_token' => $account->access_token,
        ])->throw()->json();
        if (empty($result['access_token']) || empty($result['expires_in'])) { throw new RuntimeException('Token refresh not confirmed'); }
        $account->update(['access_token' => $result['access_token'], 'expires_at' => now()->addSeconds((int) $result['expires_in'])]);
    }

    public function send(InstagramAccount $account, array $recipient, string $text): void
    {
        $result = Http::withToken($account->access_token)->timeout(5)->post($this->base().'/'.$account->instagram_id.'/messages', [
            'recipient' => $recipient, 'message' => ['text' => $text],
        ])->throw()->json();
        if (empty($result['message_id'])) { throw new RuntimeException('Message not confirmed'); }
    }

    public function replyToComment(InstagramAccount $account, string $commentId, string $text): void
    {
        $result = Http::withToken($account->access_token)->timeout(5)->post($this->base().'/'.$commentId.'/replies', ['message' => $text])->throw()->json();
        if (empty($result['id'])) { throw new RuntimeException('Comment reply not confirmed'); }
    }
}
