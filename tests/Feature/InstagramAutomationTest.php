<?php

namespace Tests\Feature;

use App\Models\InstagramAccount;
use App\Models\InstagramRule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class InstagramAutomationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.instagram.app_id'=>'1234','services.instagram.app_secret'=>'app-secret','services.instagram.webhook_secret'=>'sign-secret','services.instagram.verify_token'=>'verify-secret','services.instagram.version'=>'v27.0']);
    }

    private function account(array $overrides = []): InstagramAccount
    {
        return InstagramAccount::create(array_merge(['instagram_id'=>'1001','username'=>'hadeel','access_token'=>'test-token','expires_at'=>now()->addDays(30),'enabled'=>true,'subscribed'=>true], $overrides));
    }

    private function rule(InstagramAccount $account, array $overrides = []): InstagramRule
    {
        return InstagramRule::create(array_merge(['instagram_account_id'=>$account->id,'name'=>'Portfolio','trigger'=>'comment','media_id'=>'1002','keyword'=>'بورتفوليو','private_reply'=>'https://example.com/','public_reply'=>'تم الإرسال','enabled'=>true], $overrides));
    }

    private function comment(string $text = 'بورتفوليو!', string $id = '1003', string $media = '1002'): array
    {
        return ['object'=>'instagram','entry'=>[['id'=>'1001','changes'=>[['field'=>'comments','value'=>['id'=>$id,'text'=>$text,'from'=>['id'=>'1004'],'media'=>['id'=>$media]]]]]]];
    }

    private function event(array $body, bool $signed = true)
    {
        $raw = json_encode($body);
        return $this->call('POST','/webhooks/instagram',[],[],[],['CONTENT_TYPE'=>'application/json','HTTP_X_HUB_SIGNATURE_256'=>$signed?'sha256='.hash_hmac('sha256',$raw,'sign-secret'):'sha256=invalid'],$raw);
    }

    public function test_dashboard_is_admin_only_and_renders_brand(): void
    {
        $this->get('/admin/instagram')->assertRedirect('/login');
        $this->withSession(['admin_id'=>1])->get('/admin/instagram')->assertOk()->assertSee('أتمتة إنستغرام')->assertSee('hadeel-dove.svg');
        $this->get('/')->assertOk()->assertSee('hadeel-dove.svg')->assertSee('hadeel-brand.css');
    }

    public function test_verify_and_reject_invalid_signatures(): void
    {
        $this->get('/webhooks/instagram?hub.mode=subscribe&hub.verify_token=verify-secret&hub.challenge=42')->assertOk()->assertSee('42');
        $this->get('/webhooks/instagram?hub.mode=subscribe&hub.verify_token=incorrect&hub.challenge=42')->assertForbidden();
        $this->event($this->comment(), false)->assertForbidden();
    }

    public function test_matching_comment_sends_once_even_on_duplicate_delivery(): void
    {
        $account = $this->account(); $this->rule($account);
        Http::fake(['*/messages'=>Http::response(['message_id'=>'m1']), '*/replies'=>Http::response(['id'=>'r1'])]);
        $this->event($this->comment())->assertOk();
        $this->event($this->comment())->assertOk();
        $this->event($this->comment('different','1005'))->assertOk();
        $this->event($this->comment('بورتفوليو','1006','999'))->assertOk();
        Http::assertSentCount(2);
        Http::assertSent(fn ($r) => str_ends_with($r->url(),'/messages') && $r['recipient']['comment_id']==='1003');
        $this->assertDatabaseCount('instagram_events',1);
        $this->assertDatabaseHas('instagram_events',['status'=>'sent']);
        $this->assertNotSame('test-token', DB::table('instagram_accounts')->value('access_token'));
    }

    public function test_failed_private_reply_does_not_claim_public_reply_or_repeat(): void
    {
        $this->rule($this->account());
        Http::fake(['*'=>Http::response(['error'=>['message'=>'restricted']],400)]);
        $this->event($this->comment())->assertOk(); $this->event($this->comment())->assertOk();
        Http::assertSentCount(1); $this->assertDatabaseHas('instagram_events',['status'=>'failed']);
    }

    public function test_message_matches_once_and_echo_is_ignored(): void
    {
        $this->rule($this->account(),['trigger'=>'message','media_id'=>null,'keyword'=>'أسعار','public_reply'=>null]);
        Http::fake(['*/messages'=>Http::response(['message_id'=>'m2'])]);
        $entry=['sender'=>['id'=>'1004'],'recipient'=>['id'=>'1001'],'timestamp'=>now()->timestamp*1000,'message'=>['mid'=>'message-1','text'=>'شو اسعار؟']];
        $body=['object'=>'instagram','entry'=>[['id'=>'1001','messaging'=>[$entry]]]];
        $this->event($body)->assertOk(); $this->event($body)->assertOk();
        $body['entry'][0]['messaging'][0]['message']['mid']='message-2';
        $body['entry'][0]['messaging'][0]['message']['is_echo']=true;
        $this->event($body)->assertOk(); Http::assertSentCount(1);
    }

    public function test_inactive_account_and_csrf_protection(): void
    {
        $this->rule($this->account(['enabled'=>false])); Http::fake();
        $this->event($this->comment())->assertOk(); Http::assertNothingSent();
        $this->withSession(['admin_id'=>1,'_token'=>'good'])->post('/admin/instagram/account',['action'=>'toggle','_token'=>'bad'])->assertStatus(419);
        $this->post('/admin/instagram/account',['action'=>'toggle','_token'=>'good'])->assertRedirect('/admin/instagram');
        $this->assertDatabaseHas('instagram_accounts',['enabled'=>true]);
    }

    public function test_oauth_callback_uses_state_and_subscribes_before_enabling(): void
    {
        Http::fake([
            'https://api.instagram.com/oauth/access_token'=>Http::response(['access_token'=>'short']),
            'https://graph.instagram.com/access_token*'=>Http::response(['access_token'=>'long','expires_in'=>500000]),
            '*/me*'=>Http::response(['user_id'=>'1001','username'=>'hadeel']),
            '*/subscribed_apps'=>Http::response(['success'=>true]),
        ]);
        $this->withSession(['admin_id'=>1,'instagram_oauth_state'=>'state123'])->get('/admin/instagram/callback?state=bad&code=test')->assertForbidden();
        $this->withSession(['admin_id'=>1,'instagram_oauth_state'=>'state123'])->get('/admin/instagram/callback?state=state123&code=test')->assertRedirect('/admin/instagram');
        $this->assertDatabaseHas('instagram_accounts',['instagram_id'=>'1001','subscribed'=>true,'enabled'=>false]);
    }

    public function test_admin_can_create_edit_and_render_rules_for_owned_media(): void
    {
        $account = $this->account();
        Http::fake(['*/media*'=>Http::response(['data'=>[['id'=>'1002','caption'=>'My Reel','media_product_type'=>'REELS']]])]);
        $data = ['_token'=>'good','name'=>'رابط البورتفوليو','trigger'=>'comment','media_id'=>'1002','keyword'=>'بورتفوليو','private_reply'=>'https://example.com','public_reply'=>'تم الإرسال','enabled'=>'1'];
        $this->withSession(['admin_id'=>1,'_token'=>'good'])->post('/admin/instagram/rules',$data)->assertRedirect('/admin/instagram');
        $this->assertDatabaseHas('instagram_rules',['instagram_account_id'=>$account->id,'media_id'=>'1002','enabled'=>true]);
        $rule = InstagramRule::firstOrFail();
        $this->get('/admin/instagram')->assertOk()->assertSee('رابط البورتفوليو');
        $data['keyword']='رابط';
        $this->post('/admin/instagram/rules/'.$rule->id.'/edit',$data)->assertRedirect('/admin/instagram');
        $this->assertDatabaseHas('instagram_rules',['id'=>$rule->id,'keyword'=>'رابط']);
        $this->post('/admin/instagram/rules/'.$rule->id.'/action',['_token'=>'good','action'=>'delete'])->assertRedirect('/admin/instagram');
        $this->assertDatabaseCount('instagram_rules',0);
    }
}
