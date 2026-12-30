<?php

namespace App\Support;

use App\Models\InstagramAccount;
use Illuminate\Support\Facades\Http;

/** Read-only analytics. Missing or restricted measurements remain null. */
class InstagramAnalytics
{
    private function get(InstagramAccount $account, string $path, array $params): array
    {
        $base = ($account->usesUnifiedLogin() ? 'https://graph.facebook.com/' : 'https://graph.instagram.com/').config('services.instagram.version');
        return Http::withToken($account->access_token)->timeout(5)->get($base.'/'.$path, $params)->throw()->json() ?? [];
    }

    private function number($value): int|float|null
    {
        return is_numeric($value) && $value >= 0 ? $value + 0 : null;
    }

    public function profile(InstagramAccount $account): array
    {
        $profile = $this->get($account, $account->instagram_id, ['fields'=>'id,username,followers_count,follows_count,media_count']);
        return ['username'=>$profile['username'] ?? $account->username,
            'followers_count'=>$this->number($profile['followers_count'] ?? null),
            'follows_count'=>$this->number($profile['follows_count'] ?? null),
            'media_count'=>$this->number($profile['media_count'] ?? null)];
    }

    private function range(int $days): array
    {
        $until = now()->startOfDay();
        return ['since'=>$until->copy()->subDays($days)->timestamp, 'until'=>$until->timestamp];
    }

    public function overview(InstagramAccount $account, int $days, bool $engagement = false): array
    {
        $metrics = $engagement ? ['likes','comments','saves','shares','replies','profile_links_taps'] : ['reach','views','accounts_engaged','total_interactions'];
        $values = array_fill_keys($metrics, null);
        $params = $this->range($days) + ['period'=>'day','metric_type'=>'total_value'];
        $endpoint = $account->instagram_id.'/insights';
        $data = $this->get($account, $endpoint, $params + ['metric'=>implode(',', $metrics)]);
        foreach ($data['data'] ?? [] as $metric) {
            $name = $metric['name'] ?? '';
            if (array_key_exists($name, $values)) { $values[$name] = $this->number(data_get($metric, 'total_value.value')); }
        }
        return ['metrics'=>$values, 'range'=>$this->range($days)];
    }

    public function trend(InstagramAccount $account, int $days): array
    {
        $data = $this->get($account, $account->instagram_id.'/insights', $this->range($days) + ['metric'=>'reach','period'=>'day','metric_type'=>'time_series']);
        $points = [];
        foreach ($data['data'] ?? [] as $metric) {
            if (($metric['name'] ?? '') !== 'reach') { continue; }
            foreach ($metric['values'] ?? [] as $point) {
                if (!is_string($point['end_time'] ?? null)) { continue; }
                $points[] = ['end_time'=>$point['end_time'],'value'=>$this->number($point['value'] ?? null)];
            }
        }
        return $points;
    }

    public function breakdown(InstagramAccount $account, int $days, string $kind): array
    {
        $params = match ($kind) {
            'growth' => $this->range($days) + ['metric'=>'follows_and_unfollows','period'=>'day','metric_type'=>'total_value','breakdown'=>'follow_type'],
            'reach_audience' => $this->range($days) + ['metric'=>'reach','period'=>'day','metric_type'=>'total_value','breakdown'=>'follow_type'],
            default => ['metric'=>'follower_demographics','period'=>'lifetime','metric_type'=>'total_value','timeframe'=>$days === 7 ? 'this_week' : 'this_month','breakdown'=>$kind],
        };
        $data = $this->get($account, $account->instagram_id.'/insights', $params);
        $rows = [];
        foreach (data_get($data, 'data.0.total_value.breakdowns.0.results', []) as $result) {
            $label = $result['dimension_values'][0] ?? null;
            $value = $this->number($result['value'] ?? null);
            if (is_string($label) && $value !== null) { $rows[] = ['label'=>$label,'value'=>$value]; }
        }
        usort($rows, fn ($a, $b) => $b['value'] <=> $a['value']);
        return $rows;
    }

    public function media(InstagramAccount $account): array
    {
        $data = $this->get($account, $account->instagram_id.'/media', ['fields'=>'id,caption,media_type,media_product_type,permalink,timestamp,like_count,comments_count','limit'=>25]);
        return array_values(array_map(fn ($item) => [
            'id'=>(string) $item['id'], 'caption'=>mb_substr((string) ($item['caption'] ?? ''), 0, 140),
            'type'=>$item['media_product_type'] ?? $item['media_type'] ?? 'FEED',
            'permalink'=>$item['permalink'] ?? null, 'timestamp'=>$item['timestamp'] ?? null,
            'likes'=>$this->number($item['like_count'] ?? null), 'comments'=>$this->number($item['comments_count'] ?? null),
        ], $data['data'] ?? []));
    }

    public function item(InstagramAccount $account, string $id): ?array
    {
        // Only request insights for media owned by this linked account.
        $item = collect($this->media($account))->first(fn ($item) => $item['id'] === $id);
        if (!$item) { return null; }
        $core = ['views','reach','saved','shares','total_interactions'];
        $metrics = $item['type'] === 'REELS' ? array_merge($core, ['ig_reels_avg_watch_time','reels_skip_rate']) : $core;
        $values = array_fill_keys($metrics, null);
        $endpoint = $id.'/insights';
        try { $data = $this->get($account, $endpoint, ['metric'=>implode(',', $metrics)]); }
        catch (\Illuminate\Http\Client\RequestException $e) {
            if ($e->response->status() !== 400 || count($metrics) === count($core)) { throw $e; }
            $data = $this->get($account, $endpoint, ['metric'=>implode(',', $core)]);
        }
        foreach ($data['data'] ?? [] as $metric) {
            $name = $metric['name'] ?? '';
            if (array_key_exists($name, $values)) { $values[$name] = $this->number(data_get($metric, 'values.0.value')); }
        }
        return $values;
    }
}
