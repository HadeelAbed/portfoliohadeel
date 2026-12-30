<?php

namespace Tests\Feature;

use App\Models\InstagramAccount;
use App\Models\Setting;
use App\Support\WeeklyContentPlanner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WeeklyContentPlannerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(\Illuminate\Support\Carbon::parse('2026-12-26 14:00:00','Asia/Jerusalem'));
    }

    public function test_private_week_and_csrf(): void
    {
        $this->get('/admin/content-studio?tab=weekly')->assertRedirect('/login');
        $this->postJson('/admin/content-studio/generate',['mode'=>'weekly'])->assertRedirect('/login');
        $this->withSession(['admin_id'=>1,'_token'=>'csrf'])->get('/admin/content-studio?tab=weekly')->assertOk()->assertSee('2026-12-27');
        $this->postJson('/admin/content-studio/generate',['mode'=>'weekly','week'=>'2026-12-27','action'=>'create'])->assertStatus(419);
        $this->postJson('/admin/content-studio/generate',['mode'=>'weekly','week'=>'2027-01-03','action'=>'create','_token'=>'csrf'])->assertUnprocessable();
    }

    public function test_first_open_creates_once_and_keeps_real_metrics(): void
    {
        InstagramAccount::create(['instagram_id'=>'1001','username'=>'hadeel','access_token'=>'secret-test','login_mode'=>'unified','enabled'=>true,'subscribed'=>true]);
        Http::fake([
            '*/1001/insights*'=>Http::response(['data'=>[['name'=>'views','total_value'=>['value'=>123]],['name'=>'reach','total_value'=>['value'=>0]]]]),
            '*/1001/media*'=>Http::response(['data'=>[['id'=>'42','caption'=>'بورتفليو','media_product_type'=>'REELS','like_count'=>5,'comments_count'=>2]]]),
            '*/42/insights*'=>Http::response(['data'=>[['name'=>'views','values'=>[['value'=>100]]],['name'=>'reels_skip_rate','values'=>[['value'=>77.4]]]]]),
        ]);
        $payload=['mode'=>'weekly','week'=>'2026-12-27','action'=>'create','_token'=>'csrf'];
        $this->withSession(['admin_id'=>1,'_token'=>'csrf'])->postJson('/admin/content-studio/generate',$payload)->assertOk();
        $planner=app(WeeklyContentPlanner::class);
        $plan=$planner->find('2026-12-27');
        $this->assertCount(5,$plan['items']);
        $this->assertSame(3,count(array_filter($plan['items'],fn($i)=>$i['type']==='reel')));
        $this->assertSame(2,count(array_filter($plan['items'],fn($i)=>$i['type']==='carousel')));
        $this->assertSame(123,$plan['analytics']['metrics']['views']);
        $this->assertSame(0,$plan['analytics']['metrics']['reach']);
        $this->assertSame(77.4,$plan['analytics']['sample']['skip']);
        $this->assertStringContainsString('تخطيًا مرتفعًا',$plan['focus']);
        $this->assertStringNotContainsString('secret-test',json_encode($plan));
        $this->get('/admin/content-studio?tab=weekly')->assertOk()->assertSee('برومبت المونتاج الكامل')->assertSee('123')->assertDontSee('secret-test');
        $this->postJson('/admin/content-studio/generate',$payload)->assertOk();
        Http::assertSentCount(3);
        $this->assertDatabaseCount('settings',1);
        $this->assertTrue(InstagramAccount::first()->enabled);
    }

    public function test_next_week_rotates_content_and_keeps_prior_week(): void
    {
        Http::preventStrayRequests();
        $planner=app(WeeklyContentPlanner::class);
        $first=$planner->ensure('2026-12-27');
        $this->travelTo(\Illuminate\Support\Carbon::parse('2027-01-03 10:00:00','Asia/Jerusalem'));
        $this->assertSame('2027-01-03',$planner->currentWeek());
        $next=$planner->ensure('2027-01-03');
        $this->assertNotSame($first['items'][0]['title'],$next['items'][0]['title']);
        $this->assertSame($first,$planner->find('2026-12-27'));
        $this->assertCount(2,$planner->weeks());
        Http::assertNothingSent();
    }

    public function test_import_and_status_never_overwrite_original(): void
    {
        $planner=app(WeeklyContentPlanner::class);
        $initial=$planner->ensure('2026-12-27');
        $body=['mode'=>'weekly','week'=>'2026-12-27','_token'=>'csrf'];
        $this->withSession(['admin_id'=>1,'_token'=>'csrf'])->postJson('/admin/content-studio/generate',$body+['action'=>'import','plan'=>'{}'])->assertUnprocessable();
        $import=$initial; $import['items'][0]['title']='خطة مستوردة';
        $this->postJson('/admin/content-studio/generate',$body+['action'=>'import','plan'=>json_encode($import,JSON_UNESCAPED_UNICODE)])->assertOk();
        $this->assertSame($initial,$planner->find('2026-12-27','auto'));
        $this->assertSame('خطة مستوردة',$planner->find('2026-12-27','ai')['items'][0]['title']);
        $this->postJson('/admin/content-studio/generate',$body+['action'=>'import','plan'=>json_encode($import)])->assertUnprocessable();
        $this->postJson('/admin/content-studio/generate',$body+['action'=>'status','slot'=>0,'status'=>'ready','variant'=>'ai'])->assertOk();
        $this->assertSame('ready',$planner->progress('2026-12-27','ai')[0]);
        $this->assertSame([],$planner->progress('2026-12-27','auto'));
    }
}
