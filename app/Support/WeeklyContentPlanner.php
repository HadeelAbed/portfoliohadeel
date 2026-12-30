<?php

namespace App\Support;

use App\Models\InstagramAccount;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

/**
 * Private weekly editorial plans, stored independently of existing content tools.
 * No publishing, token changes, AI billing, or public endpoints.
 */
class WeeklyContentPlanner
{
    private const PREFIX = 'weekly_editorial_v1_';

    public function currentWeek(): string
    {
        $date = now('Asia/Jerusalem')->startOfDay();
        // Start preparing the next week on Saturday.
        if ($date->dayOfWeek === 6) { $date->addDay(); }
        return $date->subDays($date->dayOfWeek)->format('Y-m-d');
    }

    public function validWeek(string $week): bool
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $week)) { return false; }
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $week, new \DateTimeZone('Asia/Jerusalem'));
        return $date && $date->format('Y-m-d') === $week && $date->format('w') === '0' && $week <= $this->currentWeek();
    }

    private function key(string $week, string $variant): string { return self::PREFIX.$variant.'_'.$week; }

    public function find(string $week, string $variant = 'auto'): ?array
    {
        $raw = Setting::query()->where('key', $this->key($week, $variant))->value('value');
        $decoded = is_string($raw) ? json_decode($raw, true) : null;
        return is_array($decoded) ? $decoded : null;
    }

    public function weeks(): array
    {
        return Setting::query()->where('key', 'like', self::PREFIX.'auto_%')
            ->orWhere('key', 'like', self::PREFIX.'ai_%')->orderByDesc('key')->pluck('key')
            ->map(fn ($key) => substr($key,-10))->filter(fn ($week) => $this->validWeek($week))
            ->unique()->sortDesc()->values()->all();
    }

    public function progress(string $week, string $variant): array
    {
        $raw = Setting::query()->where('key', $this->key($week, 'progress_'.$variant))->value('value');
        return is_string($raw) ? (json_decode($raw, true) ?: []) : [];
    }

    public function setProgress(string $week, string $variant, int $slot, string $status): void
    {
        $progress = $this->progress($week,$variant);
        $progress[$slot] = $status;
        Setting::query()->updateOrCreate(['key'=>$this->key($week,'progress_'.$variant)],['value'=>json_encode($progress)]);
    }

    public function ensure(string $week): array
    {
        if ($existing = $this->find($week)) { return $existing; }
        $analytics = $this->readAnalytics();
        $plan = $this->build($week,$analytics);
        // Unique key preserves the first plan if two authenticated views load together.
        $saved = Setting::query()->firstOrCreate(['key'=>$this->key($week,'auto')],[
            'value'=>json_encode($plan, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR),
        ]);
        return json_decode($saved->value,true);
    }

    private function readAnalytics(): array
    {
        $snapshot = ['metrics'=>[], 'sample'=>null, 'fetched_at'=>now()->toIso8601String()];
        $account = InstagramAccount::first();
        if (!$account || $account->tokenExpired()) { return $snapshot; }
        // Only three short, independent read calls; tolerate a partial failure on shared hosting.
        $base = ($account->usesUnifiedLogin() ? 'https://graph.facebook.com/' : 'https://graph.instagram.com/').config('services.instagram.version');
        $until = now('Asia/Jerusalem')->startOfDay();
        try {
            $response = Http::withToken($account->access_token)->timeout(4)->get($base.'/'.$account->instagram_id.'/insights',[
                'metric'=>'views,reach,accounts_engaged,total_interactions,saves,shares','metric_type'=>'total_value','period'=>'day',
                'since'=>$until->copy()->subDays(7)->timestamp,'until'=>$until->timestamp,
            ])->throw()->json('data') ?? [];
            foreach ($response as $metric) {
                $name = $metric['name'] ?? '';
                $value = data_get($metric,'total_value.value');
                if (in_array($name,['views','reach','accounts_engaged','total_interactions','saves','shares'],true) && is_numeric($value) && $value >= 0) {
                    $snapshot['metrics'][$name] = $value + 0;
                }
            }
        } catch (\Throwable) {}
        try {
            $media = Http::withToken($account->access_token)->timeout(4)->get($base.'/'.$account->instagram_id.'/media',[
                'fields'=>'id,caption,media_product_type,like_count,comments_count','limit'=>12,
            ])->throw()->json('data') ?? [];
            $reels = array_values(array_filter($media, fn ($m) => ($m['media_product_type'] ?? '') === 'REELS' && preg_match('/^\d{1,64}$/D',(string)($m['id'] ?? ''))));
            // Use visible engagement to select one sample; do not claim it ranks first by views.
            usort($reels, fn ($a,$b) => (($b['like_count'] ?? 0)+($b['comments_count'] ?? 0)) <=> (($a['like_count'] ?? 0)+($a['comments_count'] ?? 0)));
            if ($candidate = $reels[0] ?? null) {
                $sample = ['caption'=>mb_substr((string)($candidate['caption'] ?? ''),0,130),'views'=>null,'skip'=>null,'saved'=>null,'shares'=>null];
                try {
                    $data = Http::withToken($account->access_token)->timeout(4)->get($base.'/'.$candidate['id'].'/insights',[
                        'metric'=>'views,reach,saved,shares,ig_reels_avg_watch_time,reels_skip_rate',
                    ])->throw()->json('data') ?? [];
                    $map = ['views'=>'views','reach'=>'reach','saved'=>'saved','shares'=>'shares','ig_reels_avg_watch_time'=>'watch_ms','reels_skip_rate'=>'skip'];
                    foreach ($data as $metric) {
                        $name = $map[$metric['name'] ?? ''] ?? null;
                        $value = data_get($metric,'values.0.value');
                        if ($name && is_numeric($value) && $value >= 0) { $sample[$name]=$value+0; }
                    }
                } catch (\Throwable) {}
                $snapshot['sample']=$sample;
            }
        } catch (\Throwable) {}
        return $snapshot;
    }

    private function offset(string $week): int
    {
        $origin = new \DateTimeImmutable('2026-12-27');
        $date = new \DateTimeImmutable($week);
        return intdiv((int)$origin->diff($date)->format('%r%a'),7);
    }

    private function rotate(int $offset, int $count): int { return (($offset % $count)+$count)%$count; }

    public function build(string $week, array $analytics = []): array
    {
        $offset = $this->offset($week);
        $reels = WeeklyContentIdeas::reels();
        $carousels = WeeklyContentIdeas::carousels();
        $sample = $analytics['sample'] ?? null;
        $skip = $sample['skip'] ?? null;
        $focus = is_numeric($skip) && $skip >= 60
            ? 'العينة تُظهر تخطيًا مرتفعًا؛ نختبر افتتاحية تبدأ بنتيجة مرئية خلال أول ثانية، بدون شعار افتتاحي طويل، ونقارن التخطي في الريلز القادمة.'
            : 'نختبر افتتاحية مرئية مباشرة وهوكين مختلفين، ثم نقارن التخطي والحفظ والمشاركة بعد النشر.';
        if (!empty($sample['caption']) && preg_match('/بورتفليو|بورتفوليو|رسوخ|رُسوخ|موقع|متجر/u',$sample['caption'])) {
            $focus .= ' نخصص ريلًا لعرض مشروع فعلي بوضوح لأن العينة تتناول أحد المشاريع؛ هذا اختبار وليس إثباتًا لسبب الأداء.';
        }
        $items = [
            $this->reel($reels['showcase'][$this->rotate($offset,8)],'عرض مشروع','أصحاب المشاريع والمتابعون الجدد'),
            $this->carousel($carousels[$this->rotate($offset*2,16)],'أصحاب المشاريع'),
            $this->reel($reels['client'][$this->rotate($offset,8)],'مشكلة عميل','أصحاب المشاريع الصغيرة'),
            $this->carousel($carousels[$this->rotate($offset*2+1,16)],'طلاب ومتعلمو البرمجة'),
            $this->reel($reels['learn'][$this->rotate($offset,8)],'معلومة برمجية','مبتدئو Laravel'),
        ];
        // Five publishing days. Times are hypotheses, not measurements of active hours.
        $days = [0,1,2,4,5];
        foreach ($items as $i=>&$item) {
            $item['date'] = (new \DateTimeImmutable($week))->modify('+'.$days[$i].' days')->format('Y-m-d');
            $item['time'] = '19:00';
        }
        unset($item);
        return ['week'=>$week,'source'=>'editorial','created_at'=>now()->toIso8601String(),
            'analytics'=>$analytics,'focus'=>$focus,
            'test'=>'اختبري A وB بالتناوب على أفكار متقاربة (لا تعيدي نشر نفس الفيديو لمجرد الاختبار). سجّلي نسبة التخطي ومتوسط المشاهدة والحفظ والمشاركة بعد 48 ساعة و7 أيام؛ قارني الريلز ذات المدة والجمهور المتقاربين.',
            'items'=>$items];
    }

    private function reel(array $row,string $pillar,string $audience): array
    {
        [$title,$hook,$alt,$voice,$visuals,$cta,$caption] = $row;
        $shots = explode('|',$visuals);
        $script = $hook.' '.$voice;
        $timeline = [
            '0–2 ث | '.$hook.' | '.$shots[0].'، لقطة نتيجة مباشرة، تكبير خفيف ونص كبير.',
            '2–7 ث | '.$shots[1].'، انتقال match cut عند لحظة الحركة، نص قصير يوضح الفائدة.',
            '7–14 ث | '.$shots[2].'، قص سريع حسب الكلام مع المحافظة على قراءة الواجهة.',
            '14–19 ث | '.$cta.' | تثبيت آخر لقطة ونص CTA بخط واضح، شعار الحمامة صغير إذا كان متاحًا.',
        ];
        $prompt = "أنشئ مونتاج Instagram Reel عمودي 1080×1920 مدته 19 ثانية حول: {$title}.\n"
            ."الهدف: {$pillar}؛ الجمهور: {$audience}. الهوك من أول ثانية: «{$hook}». لا تستخدم مقدمة طويلة أو مشاهد مشاريع مزيفة.\n"
            ."التعليق الصوتي باللهجة الفلسطينية: «{$script} {$cta}».\n"
            .implode("\n",$timeline)."\nالهوية: خلفية #F7F2EA، نص داكن #2C262A، عناوين #8E5F6C وتفاصيل #B0808C، خط El Messiri. استخدم لقطات الشاشة الحقيقية المرفقة، ووضّح أي نموذج تجريبي. اترك مساحة آمنة أعلى وأسفل للواجهة. أضف captions متزامنة ومؤثرات انتقال خفيفة وصوتًا مرخصًا أو صمتًا؛ لا تعيد إنشاء واجهات أو أرقام. حافظ على المقروئية ولا تستخدم حشوًا. CTA النهائي: {$cta}";
        return ['type'=>'reel','title'=>$title,'pillar'=>$pillar,'audience'=>$audience,'hook'=>$hook,'hook_b'=>$alt,
            'script'=>$script."\n".$cta,'timeline'=>$timeline,'slides'=>[],'cta'=>$cta,'caption'=>$caption.' '.$cta."\n#تطوير_ويب #Laravel #برمجة #مشاريع_رقمية",'prompt'=>$prompt];
    }

    private function carousel(array $row,string $audience): array
    {
        [$title,$slides,$cta,$caption]=$row;
        $slides[]=$cta;
        $visuals=['عنوان كبير ومساحة سادة؛ عنصر بصري بسيط','رقم صغير واضح + أيقونة مرتبطة بالفكرة','مثال مرئي أو مخطط بسيط دون ازدحام','مربع شرح مختصر وتباين عالٍ','مقارنة أو علامة تحقق بصرية','تلخيص قابل للحفظ بخط كبير','CTA واحد وشعار الحمامة الصغير إن توفر'];
        $cards = array_map(fn ($text,$i)=>['text'=>$text,'visual'=>$visuals[$i]],$slides,array_keys($slides));
        $prompt = "صمّم كاروسيل Instagram من 7 سلايدات 1080×1350، عربي RTL، للجمهور: {$audience}. موضوع: {$title}.\n"
            ."هوية ثابتة: #F7F2EA للخلفيات، #8E5F6C للعناوين، #B0808C للتفاصيل، #2C262A للنصوص. خط El Messiri. خلفية سادة، مساحات بيضاء واسعة، بدون زخرفة زائدة، نصوص واضحة ومقروءة؛ لا تخترع شعارًا إن لم تتوفر الحمامة الأصلية.\n"
            .implode("\n",array_map(fn ($c,$i)=>'سلايد '.($i+1).' — '.$c['text'].' | '.$c['visual'],$cards,array_keys($cards)));
        return ['type'=>'carousel','title'=>$title,'pillar'=>'محتوى قابل للحفظ','audience'=>$audience,'hook'=>$slides[0],'hook_b'=>'',
            'script'=>'','timeline'=>[],'slides'=>$cards,'cta'=>$cta,'caption'=>$caption.' '.$cta."\n#تطوير_ويب #Laravel #تصميم_مواقع",'prompt'=>$prompt];
    }

    /** Import a distinct ChatGPT-authored plan without overwriting the editorial variant. */
    public function import(string $week, string $raw): array
    {
        $data=json_decode($raw,true);
        $invalid=fn()=>ValidationException::withMessages(['plan'=>'صيغة الخطة غير صحيحة. استخدمي قالب الاستيراد: 3 ريلز وكاروسيلين مع الحقول المطلوبة.']);
        if (!is_array($data) || ($data['week']??null)!==$week || !is_array($data['items']??null) || count($data['items'])!==5) { throw $invalid(); }
        $items=[]; $counts=['reel'=>0,'carousel'=>0];
        $days=[0,1,2,4,5];
        foreach (array_values($data['items']) as $i=>$item) {
            if (!is_array($item) || !isset($counts[$item['type']??''])) { throw $invalid(); }
            $type=$item['type']; $counts[$type]++;
            $clean=['type'=>$type];
            foreach (['title','pillar','audience','hook','cta','caption','prompt'] as $field) {
                if (!is_string($item[$field]??null) || trim($item[$field])==='' || mb_strlen($item[$field])>4000) { throw $invalid(); }
                $clean[$field]=trim($item[$field]);
            }
            foreach (['hook_b','script'] as $field) {
                if ($type==='reel' && (!is_string($item[$field]??null)||trim($item[$field])==='')) { throw $invalid(); }
                $clean[$field]=is_string($item[$field]??null)?mb_substr($item[$field],0,4000):'';
            }
            $clean['timeline']=[]; $clean['slides']=[];
            if ($type==='reel') {
                if (!is_array($item['timeline']??null)||count($item['timeline'])<3||count($item['timeline'])>8) { throw $invalid(); }
                foreach ($item['timeline'] as $line) { if (!is_string($line)||!trim($line)) { throw $invalid(); } $clean['timeline'][]=mb_substr($line,0,500); }
            } else {
                if (!is_array($item['slides']??null)||count($item['slides'])<5||count($item['slides'])>7) { throw $invalid(); }
                foreach ($item['slides'] as $slide) { if (!is_array($slide)||!is_string($slide['text']??null)||!is_string($slide['visual']??null)||!trim($slide['text'])||!trim($slide['visual'])) { throw $invalid(); } $clean['slides'][]=['text'=>mb_substr($slide['text'],0,500),'visual'=>mb_substr($slide['visual'],0,500)]; }
            }
            $clean['date']=(new \DateTimeImmutable($week))->modify('+'.$days[$i].' days')->format('Y-m-d');
            $clean['time']='19:00'; $items[]=$clean;
        }
        if ($counts!==['reel'=>3,'carousel'=>2]) { throw $invalid(); }
        $plan=['week'=>$week,'source'=>'chatgpt','created_at'=>now()->toIso8601String(),'analytics'=>[],
            'focus'=>is_string($data['focus']??null)?mb_substr($data['focus'],0,1500):'خطة مستوردة من ChatGPT.',
            'test'=>is_string($data['test']??null)?mb_substr($data['test'],0,1500):'قارني التخطي والحفظ والمشاركة بعد النشر.',
            'items'=>$items];
        // Keep the original editorial plan and don't silently replace an imported plan.
        if ($this->find($week,'ai')) { throw ValidationException::withMessages(['plan'=>'توجد خطة ChatGPT لهذا الأسبوع بالفعل. لم يتم استبدالها.']); }
        $encoded=json_encode($plan,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);
        if (strlen($encoded)>60000) { throw $invalid(); }
        $saved=Setting::query()->firstOrCreate(['key'=>$this->key($week,'ai')],['value'=>$encoded]);
        return json_decode($saved->value,true);
    }
}
