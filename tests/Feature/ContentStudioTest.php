<?php

namespace Tests\Feature;

use App\Models\InstagramAccount;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ContentStudioTest extends TestCase
{
    use RefreshDatabase;

    public function test_studio_is_private_and_renders_without_connections(): void
    {
        $this->get('/admin/content-studio')->assertRedirect('/login');
        $this->get('/admin/content-studio/insights')->assertRedirect('/login');
        $this->withSession(['admin_id'=>1])->get('/admin/content-studio')->assertOk()->assertSee('استوديو المحتوى')->assertSee('content-studio.js')->assertSee('data-connected="0"', false);
        $this->getJson('/admin/content-studio/insights')->assertStatus(409);
    }

    public function test_insights_reads_reels_only_and_preserves_unavailable_metrics(): void
    {
        InstagramAccount::create(['instagram_id'=>'1001','username'=>'hadeel','access_token'=>'secret','expires_at'=>now()->addDay(),'enabled'=>false,'subscribed'=>false]);
        Http::fake([
            '*/1001/media*'=>Http::response(['data'=>[['id'=>'22','caption'=>'ريل تجريبي','media_product_type'=>'REELS'],['id'=>'23','media_product_type'=>'FEED']]]),
            '*/22/insights*'=>Http::response(['data'=>[['name'=>'views','values'=>[['value'=>123]]],['name'=>'saved','values'=>[['value'=>0]]]]]),
        ]);
        $this->withSession(['admin_id'=>1])->getJson('/admin/content-studio/insights')->assertOk()->assertJsonCount(1,'reels')->assertJsonPath('reels.0.metrics.views',123)->assertJsonPath('reels.0.metrics.saved',0)->assertJsonPath('reels.0.metrics.reach',null)->assertJsonMissing(['access_token'=>'secret']);
        $this->getJson('/admin/content-studio/insights')->assertOk();
        Http::assertSentCount(2);
    }

    public function test_ai_requires_csrf_and_explicit_consent_and_is_optional(): void
    {
        $this->withSession(['admin_id'=>1, '_token'=>'test-csrf'])->postJson('/admin/content-studio/generate',[])->assertStatus(419);
        config(['services.content_studio.gemini_key'=>null]);
        $this->postJson('/admin/content-studio/generate', ['_token'=>'test-csrf'])->assertStatus(503);
        config(['services.content_studio.gemini_key'=>'test-key']);
        $this->postJson('/admin/content-studio/generate', ['_token'=>'test-csrf','topic'=>'رسوخ','format'=>'showcase','tone'=>'palestinian','duration'=>'30','cta'=>'none'])->assertJsonValidationErrors('consent');
        Http::fake(['generativelanguage.googleapis.com/*'=>Http::response(['candidates'=>[['content'=>['parts'=>[['text'=>json_encode(['hooks'=>['هوك'], 'script'=>'سكريبت', 'caption'=>'كابشن', 'shots'=>['لقطة']])]]]]]])]);
        $this->postJson('/admin/content-studio/generate', ['_token'=>'test-csrf','topic'=>'رسوخ','format'=>'showcase','tone'=>'palestinian','duration'=>'30','cta'=>'none','consent'=>true])->assertOk()->assertJsonPath('engine','ai')->assertJsonPath('script','سكريبت');
        Http::assertSent(fn($request)=>$request->hasHeader('x-goog-api-key','test-key'));
    }
}
