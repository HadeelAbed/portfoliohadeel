<?php

namespace Tests\Feature;

use App\Models\InstagramAccount;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class InstagramAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    private function account(): InstagramAccount
    {
        config(['services.instagram.version'=>'v27.0']);
        return InstagramAccount::create(['instagram_id'=>'1001','username'=>'hadeel','access_token'=>'private-token','login_mode'=>'unified','enabled'=>true,'subscribed'=>true]);
    }

    public function test_analytics_page_is_authenticated_and_read_only(): void
    {
        $account = $this->account();
        Http::preventStrayRequests();
        $this->get('/admin/instagram?tab=analytics')->assertRedirect();
        $this->withSession(['admin_id'=>1])->get('/admin/instagram?tab=analytics')->assertOk()->assertSee('@hadeel')->assertDontSee('private-token');
        $this->get('/admin/instagram')->assertOk()->assertSee('tab=analytics');
        $this->assertTrue($account->fresh()->enabled);
        Http::assertNothingSent();
    }

    public function test_profile_and_period_totals_preserve_zero_and_missing_values(): void
    {
        $this->account();
        Http::fake([
            'https://graph.facebook.com/v27.0/1001?*'=>Http::response(['id'=>'1001','username'=>'hadeel','followers_count'=>253,'follows_count'=>0]),
            'https://graph.facebook.com/v27.0/1001/insights*'=>Http::response(['data'=>[
                ['name'=>'views','total_value'=>['value'=>780]], ['name'=>'reach','total_value'=>['value'=>0]],
            ]]),
        ]);
        $this->withSession(['admin_id'=>1])->getJson('/admin/instagram/media?analytics=profile')->assertOk()->assertJsonPath('data.followers_count',253)->assertJsonPath('data.follows_count',0)->assertJsonPath('data.media_count',null)->assertDontSee('private-token');
        $this->getJson('/admin/instagram/media?analytics=overview&days=30')->assertOk()->assertJsonPath('data.metrics.views',780)->assertJsonPath('data.metrics.reach',0)->assertJsonPath('data.metrics.accounts_engaged',null);
        Http::assertSent(fn ($r) => str_contains($r->url(), '/insights') && $r['period']==='day' && $r['metric_type']==='total_value' && (int)$r['until']-(int)$r['since']===30*86400);
        $this->getJson('/admin/instagram/media?analytics=overview&days=99')->assertUnprocessable();
    }

    public function test_media_insights_are_limited_to_owned_content_and_keep_core_metrics_when_optional_metrics_fail(): void
    {
        $this->account();
        Http::fake(function ($r) {
            if (str_contains($r->url(), '/1001/media')) { return Http::response(['data'=>[['id'=>'42','media_product_type'=>'REELS','like_count'=>0]]]); }
            if (str_contains($r->url(), '/42/insights')) {
                return str_contains($r['metric'], 'reels_skip_rate') ? Http::response(['error'=>['code'=>100]],400) : Http::response(['data'=>[['name'=>'views','values'=>[['value'=>72]]]]]);
            }
            throw new \RuntimeException('Unexpected endpoint');
        });
        $this->withSession(['admin_id'=>1])->getJson('/admin/instagram/media?analytics=item&id=999')->assertNotFound();
        Http::assertSentCount(1);
        $this->getJson('/admin/instagram/media?analytics=item&id=42')->assertOk()->assertJsonPath('data.views',72)->assertJsonPath('data.reels_skip_rate',null)->assertJsonPath('data.reach',null);
        Http::assertSentCount(4);
    }

    public function test_permission_failure_does_not_expose_meta_error_or_change_automation(): void
    {
        $account = $this->account();
        Http::fake(['*'=>Http::response(['error'=>['code'=>200,'message'=>'private-token']],403)]);
        $this->withSession(['admin_id'=>1])->getJson('/admin/instagram/media?analytics=country')->assertStatus(502)->assertJsonPath('meta_code',200)->assertDontSee('private-token');
        $this->assertTrue($account->fresh()->enabled);
        $this->assertSame('private-token',$account->fresh()->access_token);
    }

    public function test_trend_and_demographics_parse_real_api_shapes(): void
    {
        $this->account();
        Http::fake(fn ($r) => $r['metric_type']==='time_series' ? Http::response(['data'=>[['name'=>'reach','values'=>[['end_time'=>'2026-12-23T08:00:00+0000','value'=>12],['end_time'=>'2026-12-24T08:00:00+0000','value'=>0]]]]]) : Http::response(['data'=>[['total_value'=>['breakdowns'=>[['results'=>[['dimension_values'=>['PS'],'value'=>12],['dimension_values'=>['SA'],'value'=>29]]]]]]]]));
        $this->withSession(['admin_id'=>1])->getJson('/admin/instagram/media?analytics=trend')->assertOk()->assertJsonPath('data.1.value',0);
        $this->getJson('/admin/instagram/media?analytics=country&days=30')->assertOk()->assertJsonPath('data.0.label','SA')->assertJsonPath('data.0.value',29);
    }
}
