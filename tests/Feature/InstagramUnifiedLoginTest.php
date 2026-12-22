<?php

namespace Tests\Feature;

use App\Models\InstagramAccount;
use App\Support\InstagramApi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class InstagramUnifiedLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'services.instagram.app_id' => '1234',
            'services.instagram.app_secret' => 'test-app-secret',
            'services.instagram.login_config_id' => '999',
            'services.instagram.expected_account_id' => '1001',
            'services.instagram.webhook_secret' => null,
            'services.instagram.verify_token' => 'verify-test',
            'services.instagram.version' => 'v27.0',
            'services.instagram.redirect_uri' => 'https://example.com/admin/instagram/callback',
        ]);
    }

    public function test_unified_authorization_uses_configuration_and_fresh_session_state(): void
    {
        $response = $this->withSession(['admin_id'=>1, '_token'=>'csrf'])->post('/admin/instagram/connect', ['_token'=>'csrf']);
        $response->assertRedirect();
        $url = $response->headers->get('Location');
        $this->assertSame('www.facebook.com', parse_url($url, PHP_URL_HOST));
        parse_str(parse_url($url, PHP_URL_QUERY), $params);
        $this->assertSame('999', $params['config_id']);
        $this->assertSame('code', $params['response_type']);
        $this->assertSame(session('instagram_oauth_state'), $params['state']);
        $this->assertArrayNotHasKey('scope', $params);
        $this->assertStringNotContainsString('test-app-secret', $url);
    }

    public function test_unified_callback_matches_expected_asset_and_persists_non_expiring_token(): void
    {
        Http::fake([
            'https://graph.facebook.com/v27.0/oauth/access_token*' => Http::response(['access_token'=>'system-token']),
            'https://graph.facebook.com/v27.0/me/assigned_instagram_accounts*' => Http::response(['data'=>[
                ['id'=>'1002','username'=>'other'],
                ['id'=>'1001','username'=>'hadeel'],
            ]]),
            'https://graph.facebook.com/v27.0/1001/subscribed_apps' => Http::response(['success'=>true]),
        ]);
        $this->withSession(['admin_id'=>1, 'instagram_oauth_state'=>'oauth-state'])
            ->get('/admin/instagram/callback?state=oauth-state&code=test')->assertRedirect('/admin/instagram');
        $this->assertDatabaseHas('instagram_accounts', ['instagram_id'=>'1001','login_mode'=>'unified','expires_at'=>null,'subscribed'=>true,'enabled'=>false]);
        $this->assertNotSame('system-token', DB::table('instagram_accounts')->value('access_token'));
        Http::assertSentCount(3);
        $this->get('/admin/instagram')->assertOk()->assertSee('بلا تاريخ انتهاء محدد');
        $this->get('/admin/content-studio')->assertOk()->assertSee('data-connected="1"', false);
    }

    public function test_unified_rejects_an_unexpected_account(): void
    {
        Http::fake([
            'https://graph.facebook.com/v27.0/oauth/access_token*' => Http::response(['access_token'=>'system-token']),
            'https://graph.facebook.com/v27.0/me/assigned_instagram_accounts*' => Http::response(['data'=>[['id'=>'1002','username'=>'other']]]),
        ]);
        $this->withSession(['admin_id'=>1,'instagram_oauth_state'=>'oauth-state'])
            ->get('/admin/instagram/callback?state=oauth-state&code=test')->assertRedirect('/admin/instagram');
        $this->assertDatabaseCount('instagram_accounts',0);
        Http::assertSentCount(2);
    }

    public function test_unified_token_uses_facebook_graph_and_does_not_refresh_like_instagram_token(): void
    {
        $account = InstagramAccount::create(['instagram_id'=>'1001','username'=>'hadeel','access_token'=>'system-token','expires_at'=>null,'login_mode'=>'unified','enabled'=>false,'subscribed'=>true]);
        Http::fake([
            'https://graph.facebook.com/v27.0/1001/media*'=>Http::response(['data'=>[['id'=>'42']]]),
            'https://graph.facebook.com/v27.0/1001?*'=>Http::response(['id'=>'1001','username'=>'hadeel']),
            'https://graph.facebook.com/v27.0/1001/messages'=>Http::response(['message_id'=>'sent']),
            'https://graph.facebook.com/v27.0/42/replies'=>Http::response(['id'=>'reply']),
        ]);
        $api = app(InstagramApi::class);
        $this->assertFalse($account->tokenExpired());
        $this->assertSame([['id'=>'42']], $api->media($account));
        $api->refresh($account);
        $api->send($account, ['comment_id'=>'42'], 'Test reply');
        $api->replyToComment($account, '42', 'Test reply');
        Http::assertSentCount(4);
        $this->assertNull($account->fresh()->expires_at);
    }
}
