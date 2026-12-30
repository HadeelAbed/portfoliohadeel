@extends('admin.layout')
@section('title', 'أتمتة إنستغرام')
@section('content')
<style>
    .ig{max-width:1250px;margin:auto;direction:rtl}.ig h1,.ig h2,.ig h3{color:var(--accent);line-height:1.5}.ig p{color:var(--text-secondary);line-height:1.7}.ig-head{display:flex;justify-content:space-between;align-items:center;gap:20px;margin:4px 0 24px}.ig-head h1{font-size:clamp(1.65rem,3vw,2.3rem);margin-bottom:4px}.ig-panel{background:var(--bg-card);border:1px solid var(--border);border-radius:18px;padding:24px;margin-bottom:20px}.ig-grid{display:grid;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr);gap:20px}.ig-summary{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin:20px 0}.ig-stat{background:var(--bg-card);border:1px solid var(--border);padding:18px;border-radius:16px}.ig-stat strong{display:block;font-size:32px;color:var(--accent);font-weight:700}.ig-stat span{font-size:13px;color:var(--text-secondary)}.ig-tag{display:inline-block;padding:5px 12px;border-radius:20px;background:var(--accent-soft);color:var(--accent);font-size:12px}.ig-status{display:flex;gap:12px;align-items:center;flex-wrap:wrap}.ig-dot{width:10px;height:10px;border-radius:50%;background:#a39399;display:inline-block}.ig-dot.on{background:#398460}.ig-actions{display:flex;align-items:center;flex-wrap:wrap;gap:9px;margin-top:16px}.ig-actions form{display:inline-flex}.ig-label{display:block;font-size:13px;font-weight:600;margin:16px 0 7px;color:var(--text-primary)}.ig input:not([type=checkbox]),.ig textarea,.ig select{width:100%;padding:11px 12px;border:1px solid var(--border);background:var(--bg-input);color:var(--text-primary);border-radius:10px;font:inherit}.ig textarea{min-height:84px;resize:vertical}.ig .btn{line-height:1.5;white-space:normal}.ig-table{width:100%;border-collapse:collapse}.ig-table th,.ig-table td{text-align:right;padding:12px 8px;border-bottom:1px solid var(--border);font-size:13px;vertical-align:top}.ig-table th{color:var(--accent)}.ig-row{border-bottom:1px solid var(--border);padding:18px 0}.ig-row:last-child{border:0}.ig-url{font-family:monospace!important;font-size:12px!important;direction:ltr}.ig-note{padding:12px;border-radius:10px;background:var(--accent-soft);margin:14px 0;font-size:13px}.ig-check{display:flex;gap:7px;align-items:center;margin:16px 0}.ig-empty{padding:30px 0;text-align:center}.ig-details summary{cursor:pointer;color:var(--accent);font-size:13px;margin-top:12px}.ig-text{white-space:pre-wrap;overflow-wrap:anywhere}.ig-edit-form{padding:12px;background:var(--bg-primary);border-radius:12px;margin-top:10px}.ig-errors{background:#fff2f2;color:#9a384d;padding:12px 20px;border-radius:12px;margin-bottom:14px}.ig-errors ul{padding-inline-start:20px}.ig strong{overflow-wrap:anywhere}@media(max-width:850px){.ig-grid{grid-template-columns:1fr}.ig-head{align-items:flex-start;flex-direction:column}.ig-panel{padding:18px}.ig-stat{padding:12px}.ig-stat strong{font-size:25px}}
</style>
<div class="ig">
    <header class="ig-head">
        <div><h1>إدارة إنستغرام</h1><p>إرسال الرابط المناسب تلقائيًا للمتابعين من التعليقات والرسائل الخاصة.</p></div>
        <span class="ig-tag">@if($account && $account->subscribed && !$account->tokenExpired()) متصل بـ Meta @else غير جاهز للإرسال @endif</span>
    </header>
    <div class="ig-actions" style="margin-bottom:20px"><a class="btn btn-primary" href="{{ route('admin.instagram.index', ['tab'=>'analytics']) }}">تحليلات Instagram</a></div>
    @if($errors->any())<div class="ig-errors" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <section class="ig-panel">
        <div class="ig-status"><span class="ig-dot {{ $account && $account->enabled && $account->subscribed && !$account->tokenExpired() ? 'on' : '' }}"></span><h2>@if($account)<bdi dir="ltr">{{ '@'.$account->username }}</bdi>@else ربط حساب إنستغرام @endif</h2></div>
        @if($account)
            <p>الأتمتة: {{ $account->enabled && $account->subscribed && !$account->tokenExpired() ? 'مفعلة' : 'متوقفة' }} · اشتراك الأحداث: {{ $account->subscribed ? 'تم' : 'غير مكتمل' }} · صلاحية الربط: {{ $account->expires_at?->format('Y-m-d') ?? 'بلا تاريخ انتهاء محدد' }}</p>
            <div class="ig-actions">
                <form action="{{ route('admin.instagram.account') }}" method="post">@csrf<input type="hidden" name="action" value="toggle"><button class="btn btn-primary">{{ $account->enabled ? 'إيقاف الأتمتة' : 'تشغيل الأتمتة' }}</button></form>
                <form action="{{ route('admin.instagram.account') }}" method="post">@csrf<input type="hidden" name="action" value="refresh"><button class="btn btn-outline">{{ $account->usesUnifiedLogin() ? 'فحص صلاحية الربط' : 'تجديد صلاحية الربط' }}</button></form>
                <form action="{{ route('admin.instagram.account') }}" method="post">@csrf<input type="hidden" name="action" value="subscribe"><button class="btn btn-outline">إعادة اشتراك الأحداث</button></form>
                <form action="{{ route('admin.instagram.account') }}" method="post" onsubmit="return confirm('سيؤدي الفصل إلى حذف قواعد الرد وسجل الإرسال من الموقع. هل تريدين المتابعة؟')">@csrf<input type="hidden" name="action" value="disconnect"><button class="btn btn-outline">فصل الحساب</button></form>
            </div>
        @else
            <p>اربطي حسابك الاحترافي Creator أو Business باستخدام تسجيل الدخول الرسمي. لا تحتاجين لإدخال كلمة مرور إنستغرام في البورتفوليو.</p>
        @endif
        @if($api->configured())
            <form class="ig-actions" action="{{ route('admin.instagram.connect') }}" method="post">@csrf<button class="btn btn-primary">{{ $account ? 'إعادة الربط' : 'ربط Instagram' }}</button></form>
        @else
            <div class="ig-note">يلزم إعداد معرف تطبيق Meta وApp Secret ومعرف التكوين والحساب ورمز تحقق Webhook في إعدادات الخادم أولًا.</div>
        @endif
        <details class="ig-details"><summary>روابط إعداد Meta للمطوّر</summary><label class="ig-label" for="igauth">OAuth Redirect URI</label><input id="igauth" class="ig-url" readonly value="{{ $api->redirectUri() }}" onclick="this.select()"><label class="ig-label" for="igwebhook">Webhook Callback URL</label><input id="igwebhook" class="ig-url" readonly value="{{ route('instagram.webhook.verify') }}" onclick="this.select()"><p>الأحداث المطلوبة: comments, messages. يجب أن يكون الرابط عامًا عبر HTTPS.</p></details>
    </section>
    @if($api->configured() && $api->unified())
    <section class="ig-panel">
        <h2>ربط برمز الوصول مباشرة</h2>
        <p>استخدمي رمز الوصول الذي أنشأتِه من التطبيق نفسه في Meta. سنتحقق من الحساب والصلاحيات والمنشورات واشتراك الأحداث قبل حفظه. يبقى الربط السابق إذا فشل التحقق.</p>
        <form action="{{ route('admin.instagram.account') }}" method="post" autocomplete="off">
            @csrf
            <input type="hidden" name="action" value="import_token">
            <label class="ig-label" for="ig_manual_token">رمز الوصول (Access Token)</label>
            <input id="ig_manual_token" type="password" name="access_token" required maxlength="4096" dir="ltr" autocomplete="new-password" spellcheck="false" autocapitalize="off">
            <div class="ig-actions"><button class="btn btn-primary" type="submit">فحص وحفظ الرمز بأمان</button></div>
        </form>
        <p>لا تشاركي الرمز أو تصوّريه. يتم حفظه مشفراً، ولن تتم تفعيل الأتمتة تلقائياً.</p>
    </section>
    @endif
    <div class="ig-summary">
        <div class="ig-stat"><strong>{{ $rules->where('enabled', true)->count() }}</strong><span>قواعد مفعلة</span></div>
        <div class="ig-stat"><strong>{{ ($counts['sent'] ?? 0) + ($counts['partial'] ?? 0) }}</strong><span>ردود خاصة مرسلة</span></div>
        <div class="ig-stat"><strong>{{ ($counts['failed'] ?? 0) + ($counts['partial'] ?? 0) }}</strong><span>تحتاج مراجعة</span></div>
    </div>
    <div class="ig-grid">
        <section class="ig-panel"><h2>قاعدة رد جديدة</h2><p>حددي كلمة مفتاحية ورسالة واحدة. يتم إرسال الرد مرة واحدة لكل تعليق أو رسالة مطابقة.</p>
            @if($account)
            <form action="{{ route('admin.instagram.rules.store') }}" method="post" class="ig-rule-form">@csrf
                @include('admin.instagram.rule-fields', ['rule'=>null])
                <button class="btn btn-primary">حفظ القاعدة</button>
            </form>
            @else <div class="ig-empty"><p>اربطي حسابك أولًا لإضافة قواعد الرد.</p></div>@endif
        </section>
        <section class="ig-panel"><h2>قواعد الرد</h2>
            @forelse($rules as $rule)
            <div class="ig-row"><div class="ig-status"><strong>{{ $rule->name }}</strong><span class="ig-tag">{{ $rule->enabled ? 'مفعلة' : 'متوقفة' }}</span></div><p>{{ $rule->trigger === 'comment' ? 'تعليق' : 'رسالة خاصة' }} · {{ $rule->keyword }}</p><p class="ig-text">{{ Str::limit($rule->private_reply, 130) }}</p>
                <div class="ig-actions"><form action="{{ route('admin.instagram.rules.action',$rule) }}" method="post">@csrf<input type="hidden" name="action" value="toggle"><button class="btn btn-outline btn-sm">{{ $rule->enabled ? 'إيقاف' : 'تفعيل' }}</button></form><form action="{{ route('admin.instagram.rules.action',$rule) }}" method="post" onsubmit="return confirm('حذف هذه القاعدة؟')">@csrf<input type="hidden" name="action" value="delete"><button class="btn btn-outline btn-sm">حذف</button></form></div>
                <details class="ig-details"><summary>تعديل القاعدة</summary><form class="ig-rule-form ig-edit-form" method="post" action="{{ route('admin.instagram.rules.update',$rule) }}">@csrf @include('admin.instagram.rule-fields', ['rule'=>$rule])<button class="btn btn-primary btn-sm">حفظ التعديل</button></form></details>
            </div>
            @empty <div class="ig-empty"><p>لا توجد قواعد بعد.</p></div>@endforelse
        </section>
    </div>
    <section class="ig-panel"><h2>آخر عمليات الإرسال</h2><p>لا نحفظ نصوص رسائل المتابعين هنا، وإنما حالة العملية فقط.</p>
        @if($events->isEmpty())<div class="ig-empty"><p>سيظهر السجل بعد وصول أول تعليق أو رسالة مطابقة.</p></div>@else
        <div style="overflow-x:auto"><table class="ig-table"><thead><tr><th>الوقت</th><th>نوع الحدث</th><th>الحالة</th></tr></thead><tbody>@foreach($events as $event)<tr><td dir="ltr">{{ $event->created_at->format('Y-m-d H:i') }}</td><td>{{ $event->trigger === 'comment' ? 'تعليق' : 'رسالة' }}</td><td>{{ ['processing'=>'قيد التحقق','sent'=>'تم الإرسال','failed'=>'لم يتأكد الإرسال','partial'=>'أرسلت الرسالة ولم يتأكد الرد العام'][$event->status] ?? $event->status }}</td></tr>@endforeach</tbody></table></div>@endif
    </section>
</div>
@if($account)<script>
    (()=>{const endpoint=@json(route('admin.instagram.media'));let mediaPromise;function getMedia(){return mediaPromise??=(fetch(endpoint,{headers:{Accept:'application/json'}}).then(r=>{if(!r.ok)throw Error();return r.json()}).then(r=>r.data).catch(e=>{mediaPromise=null;throw e}));}document.querySelectorAll('.ig-rule-form').forEach(form=>{const trigger=form.querySelector('[name=trigger]'), wrap=form.querySelector('.ig-media'), select=form.querySelector('[name=media_id]'),pub=form.querySelector('.ig-public'),status=form.querySelector('.ig-media-status');function toggle(){const comment=trigger.value==='comment';wrap.hidden=pub.hidden=!comment;select.required=comment;if(comment&&!form.dataset.loaded){status.textContent='جاري تحميل المنشورات…';getMedia().then(items=>{const previous=select.value;for(const item of items){if(Array.from(select.options).some(o=>o.value===String(item.id)))continue;const option=new Option((item.media_product_type==='REELS'?'ريل · ':'منشور · ')+(item.caption||item.timestamp||item.id).slice(0,85),item.id);select.add(option)}select.value=previous;form.dataset.loaded='1';status.textContent=items.length?'':'لا توجد منشورات متاحة.'}).catch(()=>status.textContent='تعذر تحميل المنشورات. جرّبي مرة أخرى.')}}trigger.addEventListener('change',toggle);form.querySelector('.ig-load').addEventListener('click',()=>{delete form.dataset.loaded;toggle()});toggle()})})();
</script>@endif
@endsection
