(function () {
  'use strict';
  const clean = (s, max = 1800) => String(s || '').trim().slice(0, max);
  const punctuate = s => /[.!؟?؛…]$/.test(s) ? s : s + '.';
  const arabicNum = n => Number(n).toLocaleString('en-US', {maximumFractionDigits: 1});
  const present = n => typeof n === 'number' && Number.isFinite(n);
  const words = s => clean(s, 10000).split(/\s+/).filter(Boolean).length;
  const short = (s, max = 90) => s.length > max ? s.slice(0, max).trim() + '…' : s;
  const points = text => clean(text).split(/\r?\n|[.!؟]+\s+/).map(s => s.replace(/^\s*(?:[-•–]\s*|\d+[.)]\s+)/, '').trim()).filter(Boolean);
  const formal = f => f.tone === 'formal';
  const opening = {
    showcase: [
      (t,p) => p ? `لو وريتك ${t}، شو أول إشي رح يلفت نظرك؟` : `ما أول ما يلفت انتباهك في ${t}؟`,
      (t,p) => p ? `خلّيني أفرجيك ${t} من جوّا، مش بس من برّا.` : `دعونا نستكشف ${t} من الداخل، لا من الشكل فقط.`,
      (t,p) => p ? `وراء ${t} في تفاصيل ما بتبين من أول نظرة.` : `وراء ${t} تفاصيل لا تظهر للوهلة الأولى.`,
      (t,p) => p ? `إذا بتحب تشوف كيف الأفكار بتصير حقيقية، شوف ${t}.` : `إذا أردت أن ترى كيف تتحول الأفكار إلى واقع، شاهد ${t}.`,
      (t,p) => p ? `${t} — خلّيني أفرجيك الفكرة مش بس النتيجة.` : `${t} — نظرة على الفكرة والنتيجة معًا.`
    ],
    education: [
      (t,p) => p ? `بتعرف شو الفرق اللي ممكن تعمله فكرة ${t}؟` : `ما الذي يمكن أن تغيّره فكرة ${t}؟`,
      (t,p) => p ? `قبل ما تجرّب ${t}، خلّيني أوضّح لك الفكرة.` : `قبل تجربة ${t}، دعني أوضح لك الفكرة.`,
      (t,p) => p ? `مش لازم نعقّد ${t}، خلّينا نبسّطها.` : `يمكن شرح ${t} بطريقة أبسط.`,
      (t,p) => p ? `في إشي مهم ممكن تنساه وأنت بتتعلم ${t}.` : `هناك جانب يستحق الانتباه عند تعلّم ${t}.`,
      (t,p) => p ? `لو بدك تفهم ${t} من غير لف ودوران، ركّز معي.` : `إليك طريقة مباشرة لفهم ${t}.`
    ],
    story: [
      (t,p) => p ? `خلّيني أحكيلك قصة ${t} من البداية.` : `دعني أخبرك بقصة ${t} من البداية.`,
      (t,p) => p ? `كيف وصلت لفكرة ${t}؟ هاي القصة.` : `كيف وصلت إلى فكرة ${t}؟ هذه هي القصة.`,
      (t,p) => p ? `اليوم مش بس رح أفرجيك ${t}، رح أحكيلك عن التجربة.` : `اليوم لا أعرض ${t} فقط، بل أشارك التجربة.`,
      (t,p) => p ? `${t}، بس من زاوية مختلفة عن اللي بتشوفها عالشاشة.` : `${t} من زاوية مختلفة عن النتيجة التي تراها.`,
      (t,p) => p ? `مين قال إن التجربة أهميتها بس بالنتيجة؟ خلّيني أحكيلك عن ${t}.` : `هل تكمن أهمية التجربة في النتيجة وحدها؟ لنتحدث عن ${t}.`
    ],
    problem: [
      (t,p) => p ? `كيف ممكن نتعامل مع ${t} بدون ما نعقّد الحل؟` : `كيف نتعامل مع ${t} دون تعقيد الحل؟`,
      (t,p) => p ? `خلّينا نشوف المشكلة اللي ورا ${t} قبل ما نحكي عن الحل.` : `لنفهم المشكلة المتعلقة بـ${t} قبل الحديث عن الحل.`,
      (t,p) => p ? `لو واجهك موضوع ${t}، من وين رح تبلّش؟` : `إذا واجهت مسألة ${t}، فمن أين تبدأ؟`,
      (t,p) => p ? `مش كل حل مناسب لكل حالة. خلّينا نحكي عن ${t}.` : `ليس كل حل مناسبًا لكل حالة؛ لنتناول ${t}.`,
      (t,p) => p ? `تعال أفرجيك طريقة للتفكير بـ${t}.` : `إليك طريقة للتفكير في ${t}.`
    ],
    milestone: [
      (t,p) => p ? `هاي لقطة من شغلي على ${t}، خلّيني أحكيلك شو معناها.` : `هذه لقطة من العمل على ${t}، وإليك ما تعنيه.`,
      (t,p) => p ? `النتيجة لحالها مش كفاية. شو ورا ${t}؟` : `النتيجة وحدها لا تكفي؛ ماذا وراء ${t}؟`,
      (t,p) => p ? `${t} — خلّينا نحكي عن شو اتغيّر.` : `${t} — لنتحدث عما تغير.`,
      (t,p) => p ? `قبل ما تحكم على ${t}، خلّيني أفرجيك التفاصيل.` : `قبل تقييم ${t}، دعني أعرض التفاصيل.`,
      (t,p) => p ? `شو بتعلّمنا من ${t}؟` : `ماذا نتعلم من ${t}؟`
    ]
  };
  const ctas = {
    none: ['', ''], follow: ['تابعوني لكل جديد.', 'تابعوني لكل جديد.'],
    save: ['احفظ الريل إذا حابب ترجع له بعدين.', 'احفظ الريل للرجوع إليه لاحقًا.'],
    comment: ['شو رأيك؟ احكيلي بالتعليقات.', 'ما رأيك؟ شاركني في التعليقات.'],
    contact: ['إذا بتحتاج شغل يناسب مشروعك، تواصل معي.', 'إذا كنت تحتاج حلًا مناسبًا لمشروعك، تواصل معي.']
  };
  const transitions = {
    showcase: ['خلّيني أبدأ من الفكرة.', 'وهون التفاصيل اللي حابة أفرجيكم إياها.'],
    education: ['الفكرة بتصير أوضح لما نربطها بمثال.', 'خلّينا نركّز على أهم نقطة.'],
    story: ['هيك بلّشت القصة.', 'وهون الجزء اللي حابة أشارككم إياه.'],
    problem: ['أول شي، لازم نفهم وين المشكلة.', 'بعدها بنقدر نفكّر بالحل.'],
    milestone: ['المهم مش الرقم لحاله، المهم نفهم السياق.', 'وهون التفاصيل.']
  };
  const formalTransitions = {
    showcase: ['لنبدأ بالفكرة.', 'إليك أهم التفاصيل.'], education: ['تتضح الفكرة عندما نربطها بمثال.', 'لنركز على النقطة الأساسية.'],
    story: ['هذه بداية القصة.', 'هذا هو الجانب الذي أرغب في مشاركته.'], problem: ['أولًا نفهم المشكلة.', 'ثم ننتقل إلى التفكير في الحل.'],
    milestone: ['السياق مهم بقدر النتيجة.', 'إليك التفاصيل.']
  };
  function baseGenerate(f) {
    const topic = clean(f.topic, 180).replace(/[.!؟?]+$/, '');
    if (!topic) throw new Error('أدخلي موضوع الريل أولًا.');
    const kind = opening[f.format] ? f.format : 'showcase', colloquial = !formal(f);
    const duration = [15, 30, 45, 60].includes(Number(f.duration)) ? Number(f.duration) : 30;
    const noteList = points(f.notes), budget = Math.round(duration * 2.25);
    const visibleTopic = short(topic, 100);
    const hooks = opening[kind].map(make => make(visibleTopic, colloquial));
    // Actual supplied facts can be a sharper hook than a generic question; never invent a result.
    const numericFact = noteList.find(point => /[0-9٠-٩]/.test(point) && words(point) <= 15);
    if (numericFact && kind !== 'story') hooks[0] = `${punctuate(numericFact)} ${colloquial ? 'خلّيني أوضّح لك الفكرة.' : 'إليك التفاصيل.'}`;
    const cta = (ctas[f.cta] || ctas.none)[colloquial ? 0 : 1];
    const bridge = (colloquial ? transitions : formalTransitions)[kind];
    const script = [hooks[0]];
    let used = words(hooks[0]) + words(cta);
    if (noteList.length && duration >= 30 && used + words(bridge[0]) < budget) { script.push(bridge[0]); used += words(bridge[0]); }
    let shown = 0;
    for (const note of noteList) {
      if (numericFact === note && hooks[0].startsWith(note)) continue;
      const size = words(note);
      if (used + size > budget && shown > 0) continue;
      if (used + size > budget + 12) continue;
      script.push(punctuate(note)); used += size; shown++;
    }
    if (!noteList.length) script.push(colloquial ? 'رح أبدأ بالفكرة، وبعدها أفرجيكم أهم نقطة بالتفصيل.' : 'سأبدأ بالفكرة ثم أعرض النقطة الأهم بالتفصيل.');
    if (cta) script.push(cta);
    const cap = [punctuate(topic), ...(noteList.length ? [punctuate(short(noteList[0], 130))] : []), cta].filter(Boolean).join('\n');
    const shots = kind === 'showcase' ? [`0–3 ثوانٍ: أقوى لقطة فعلية من ${short(topic, 55)} مع الهوك على خلفية #f2efe9.`, 'اعرضي أهم شاشة أو خطوة حقيقية، وقرّبي على التفصيل المذكور في السكربت.', 'اختمي بلقطة النتيجة وشعار الحمامة إن كان مناسبًا.'] : kind === 'education' || kind === 'problem' ? [`0–3 ثوانٍ: اكتبي الهوك على خلفية #f2efe9، ثم لقطة مرتبطة بـ${short(topic, 55)}.`, 'اعرضي المثال أو الدليل الذي ذكرتيه، مع عناوين #9f576f وعناصر #b96d88.', 'لقطة أخيرة توضّح الخلاصة بدون أرقام أو وعود غير مثبتة.'] : [`0–3 ثوانٍ: لقطة تلفت الانتباه من تجربتك في ${short(topic, 55)}.`, 'استخدمي لقطات توضح مراحل التجربة أو القياس الذي ذكرتيه.', 'لقطة نهائية هادئة بالهوية المعتمدة وشعار الحمامة.'];
    const advice = clean(f.context, 2000) ? 'استخدمي نتائج الريل السابق كمرجع لاختبار افتتاحية أو زاوية مختلفة. التوليد الأساسي لا يستنتج سبب الأداء من النص وحده؛ اختاري فكرة واحدة وراقبي نتائجها.' : '';
    return {hooks, script: script.join('\n\n'), caption: cap, shots, engine: 'basic', advice, missingNotes: !noteList.length};
  }
  function summarize(reels) {
    const list = Array.isArray(reels) ? reels : [], ranked = list.filter(r => present(r.metrics?.views)).sort((a,b) => b.metrics.views-a.metrics.views);
    const orderedViews = ranked.map(r=>r.metrics.views).sort((a,b)=>a-b), mid = Math.floor(orderedViews.length/2);
    const median = orderedViews.length ? (orderedViews.length%2 ? orderedViews[mid] : (orderedViews[mid-1]+orderedViews[mid])/2) : null;
    const saved = list.filter(r=>present(r.metrics?.saved)).sort((a,b)=>b.metrics.saved-a.metrics.saved);
    const shared = list.filter(r=>present(r.metrics?.shares)).sort((a,b)=>b.metrics.shares-a.metrics.shares);
    const skip = list.filter(r=>present(r.metrics?.reels_skip_rate)).sort((a,b)=>b.metrics.reels_skip_rate-a.metrics.reels_skip_rate);
    const ideas = [];
    if (ranked.length && ranked[0].metrics.views>0) ideas.push({reel:ranked[0], title:'جرّبي جزءًا ثانيًا', detail:`الريل الأعلى مشاهدة في العينة (${arabicNum(ranked[0].metrics.views)} مشاهدة). جرّبي زاوية متابعة لنفس الموضوع، بدون افتراض سبب نجاحه.`, format:'education'});
    if (saved.length && saved[0].metrics.saved>0) ideas.push({reel:saved[0], title:'حوّلي الموضوع إلى شرح عملي', detail:`هذا الريل لديه أعلى عدد حفظ متاح (${arabicNum(saved[0].metrics.saved)}). جرّبي خطوات أو قائمة مختصرة قابلة للحفظ.`, format:'education'});
    if (shared.length && shared[0].metrics.shares>0) ideas.push({reel:shared[0], title:'اختبري زاوية قابلة للمشاركة', detail:`هذا الريل لديه أعلى عدد مشاركات متاح (${arabicNum(shared[0].metrics.shares)}). اختبري شرحًا لنفس الفكرة لجمهور مشابه.`, format:'problem'});
    if (skip.length && skip[0].metrics.reels_skip_rate>0) ideas.push({reel:skip[0], title:'اختبري افتتاحية مختلفة', detail:`أعلى معدل تخطٍ متاح (${arabicNum(skip[0].metrics.reels_skip_rate)}%). جرّبي إظهار النتيجة من أول لقطة بدل المقدمة، ثم قارني ريلز متقاربة العمر.`, format:'showcase'});
    return {ranked, median, ideas, measured:ranked.length};
  }
  if (typeof module === 'object' && module.exports) module.exports = {baseGenerate, summarize, points, words};
  if (typeof document === 'undefined') return;
  const root = document.getElementById('content-studio'); if (!root) return;
  const $ = id => document.getElementById(id), form = $('cs-form');
  const el = (tag, text, className) => { const n = document.createElement(tag); if(text !== undefined) n.textContent=text; if(className) n.className=className; return n; };
  const addButton = (text, fn, style='btn btn-outline btn-sm') => {const b=el('button',text,style);b.type='button';b.addEventListener('click',fn);return b;};
  let current = null, selected = null, savedId = null, fetching = false, generating = false;
  const fields = ['topic','notes','audience','format','tone','duration','cta','context'];
  const getForm = () => Object.fromEntries(fields.map(k=>[k,form.elements.namedItem(k).value]));
  const fillForm = data => fields.forEach(k=>{if(typeof data[k]==='string') form.elements.namedItem(k).value=data[k];});
  function message(s, error=false) { $('cs-message').textContent=s; $('cs-message').classList.toggle('studio-danger',error); }
  function estimate() { const count=words($('cs-script').value), seconds=Math.round(count/2.25); $('cs-time').textContent=`${count} كلمة · حوالي ${seconds} ثانية (المدة تختلف حسب سرعة الإلقاء).`; }
  function show(result, fromDraft=false) {
    current=result; selected = result.hooks.find(h=>result.script.startsWith(h)) || null;
    $('cs-empty').hidden=true;$('cs-result').hidden=false;$('cs-engine').hidden=false;$('cs-engine').textContent=result.engine==='ai'?'توليد AI':'قوالب مجانية';
    $('cs-script').value=result.script;$('cs-caption').value=result.caption;$('cs-hooks').replaceChildren();
    for(const h of result.hooks){const b=addButton(h,()=>{const text=$('cs-script').value; if(selected && text.startsWith(selected)) $('cs-script').value=h+text.slice(selected.length); else if(!text.startsWith(h)) $('cs-script').value=h+'\n\n'+text; selected=h; [...$('cs-hooks').children].forEach(x=>x.setAttribute('aria-pressed',String(x===b))); estimate();}, 'studio-hook');b.setAttribute('aria-pressed',String(h===selected));$('cs-hooks').appendChild(b);}
    $('cs-shots').replaceChildren(...result.shots.map(s=>el('li',s)));$('cs-performance-note').hidden=!result.advice;$('cs-performance-note').textContent=result.advice||'';
    $('cs-save').disabled=false;estimate();if(!fromDraft) {savedId=null;message(result.missingNotes?'جهزت مسودة افتتاحية؛ أضيفي نقاط فعلية للحصول على سكربت مكتمل.':'تم توليد المحتوى. تقدري تعدّلي النص قبل النسخ أو الحفظ.');}
  }
  form.addEventListener('submit',e=>{e.preventDefault();try{show(baseGenerate(getForm()));}catch(error){message(error.message,true);}});
  $('cs-ai').addEventListener('click',async()=>{
    if(!form.reportValidity() || generating)return;if(root.dataset.ai!=='1'){message('خيار AI يحتاج إعداد مفتاح Gemini على السيرفر؛ استخدمي التوليد الأساسي الآن.',true);return;}
    if(!$('cs-consent')?.checked){message('وافقي أولًا على إرسال المدخلات إلى Gemini.',true);return;}
    generating=true;$('cs-ai').disabled=true;message('جاري توليد المحتوى بالذكاء الاصطناعي…');
    try {const r=await fetch(root.dataset.generateUrl,{method:'POST',headers:{'Content-Type':'application/json',Accept:'application/json'},body:JSON.stringify({...getForm(),_token:root.dataset.csrf,consent:true})});const data=await r.json();if(!r.ok)throw new Error(data.message||'تعذر التوليد.');if(!Array.isArray(data.hooks)||!data.hooks.length||!Array.isArray(data.shots))throw new Error('الاستجابة غير مكتملة. جرّبي التوليد الأساسي.');show(data);}catch(e){message(e.message||'تعذر التوليد.',true);}finally{generating=false;$('cs-ai').disabled=false;}
  });
  $('cs-script').addEventListener('input',estimate);
  async function copy(text) {try {if(navigator.clipboard){await navigator.clipboard.writeText(text);} else {const input=el('textarea');input.value=text;root.appendChild(input);input.select();const ok=document.execCommand('copy');input.remove();if(!ok)throw new Error();}message('تم النسخ.');}catch{message('تعذر النسخ التلقائي، حددي النص وانسخيه يدويًا.',true);}}
  root.querySelectorAll('[data-copy]').forEach(b=>b.addEventListener('click',()=>copy($(b.dataset.copy).value)));
  $('cs-copy-all').addEventListener('click',()=>copy(`الهوكات:\n${current.hooks.join('\n')}\n\nالسكريبت:\n${$('cs-script').value}\n\nالكابشن:\n${$('cs-caption').value}\n\nاقتراحات التصوير:\n${current.shots.join('\n')}`));
  const draftKey='hadeel-content-studio-v1';
  function drafts(){try{const data=JSON.parse(localStorage.getItem(draftKey)||'[]');return Array.isArray(data)?data.filter(x=>x&&typeof x.id==='string'&&x.form&&x.result&&Array.isArray(x.result.hooks)&&Array.isArray(x.result.shots)).slice(0,20):[];}catch{return [];}}
  function saveDrafts(list){try{localStorage.setItem(draftKey,JSON.stringify(list));return true;}catch{message('لم يتم الحفظ؛ التخزين المحلي غير متاح.',true);return false;}}
  function renderDrafts(){const list=drafts(), box=$('cs-drafts');box.replaceChildren();if(!list.length){box.appendChild(el('small','ما في مسودات محفوظة بعد.'));return;}for(const d of list){const row=el('div',undefined,'studio-draft'), label=el('div');label.appendChild(el('strong',short(d.form.topic||'مسودة',60)));label.appendChild(el('small',d.date));const controls=el('div');controls.appendChild(addButton('فتح',()=>{fillForm(d.form);show(d.result,true);savedId=d.id;message('تم فتح المسودة.');}));controls.appendChild(addButton('حذف',()=>{if(confirm('حذف هذه المسودة من المتصفح؟')&&saveDrafts(drafts().filter(x=>x.id!==d.id))){if(savedId===d.id)savedId=null;renderDrafts();}}));row.append(label,controls);box.appendChild(row);}}
  $('cs-save').addEventListener('click',()=>{if(!current)return;const id=savedId||String(Date.now())+Math.random().toString(36).slice(2), d={id,form:getForm(),result:{...current,script:$('cs-script').value,caption:$('cs-caption').value},date:new Date().toLocaleString('ar')};const list=[d,...drafts().filter(x=>x.id!==id)].slice(0,20);if(saveDrafts(list)){savedId=id;renderDrafts();message('حُفظت المسودة على هذا المتصفح.');}});renderDrafts();
  function contextFor(reel, idea) {const m=reel.metrics||{}, label=short(clean(reel.caption,260)||'ريل بدون وصف',180);const vals=[['المشاهدات','views'],['الوصول','reach'],['الحفظ','saved'],['المشاركة','shares'],['التعليقات','comments']].filter(([_,k])=>present(m[k])).map(([n,k])=>`${n}: ${arabicNum(m[k])}`);const text=`وصف ريل سابق: ${label}\n${vals.join('، ')}${present(m.reels_skip_rate)?`، تخطٍ ${arabicNum(m.reels_skip_rate)}%`:''}\n${idea?.detail||'اقتراح: اختبري زاوية مختلفة لنفس الموضوع.'}`; $('cs-context').value=clean(text,2000);if(!$('cs-topic').value.trim())$('cs-topic').value=short(label,145);if(idea?.format)$('cs-format').value=idea.format;$('cs-topic').focus();message('تمت إضافة بيانات الريل كمرجع للفكرة. عدّلي الموضوع حسب الزاوية الجديدة.');}
  function renderInsights(payload){const reels=payload.reels||[], summary=summarize(reels), box=$('cs-insights-data');box.hidden=false;const stats=$('cs-stats');stats.replaceChildren();for(const [label,value] of [['ريلز في العينة',reels.length],['أعلى مشاهدات',summary.ranked[0]?.metrics.views??null],['وسيط المشاهدات',summary.median]]){const s=el('div',undefined,'studio-stat');s.append(el('b',present(value)?arabicNum(value):'—','studio-number'),el('span',label));stats.appendChild(s);}
    const body=$('cs-reels');body.replaceChildren();const formatMetric=(m,k)=>present(m[k])?arabicNum(m[k]):'—';
    for(const reel of reels){const tr=el('tr'), title=el('td',undefined,'studio-reel');const text=short(clean(reel.caption,200)||'ريل بدون وصف',85);let link;try{const u=new URL(reel.permalink);if(u.protocol==='https:'&&['www.instagram.com','instagram.com'].includes(u.hostname)){link=el('a',text);link.href=u.href;link.target='_blank';link.rel='noopener noreferrer';}}catch{}title.append(link||el('span',text));if(reel.timestamp)title.appendChild(el('small',String(reel.timestamp).slice(0,10)));tr.appendChild(title);const m=reel.metrics||{};for(const k of ['views','reach','saved','shares','comments'])tr.appendChild(el('td',formatMetric(m,k),'studio-number'));tr.appendChild(el('td',present(m.ig_reels_avg_watch_time)?arabicNum(m.ig_reels_avg_watch_time/1000)+' ث':'—'));tr.appendChild(el('td',present(m.reels_skip_rate)?arabicNum(m.reels_skip_rate)+'%':'—'));const c=el('td');c.appendChild(addButton('استخدميه كمرجع',()=>contextFor(reel)));tr.appendChild(c);body.appendChild(tr);}
    const suggestions=$('cs-recommendations');suggestions.replaceChildren();for(const idea of summary.ideas){const row=el('div',undefined,'studio-suggestion'), content=el('div');content.append(el('h3',idea.title),el('p',idea.detail));row.append(content,addButton('حضّري ريل',()=>contextFor(idea.reel,idea)));suggestions.appendChild(row);}
    if(!summary.ideas.length)suggestions.appendChild(el('p',reels.length?'لا تتوفر بيانات كافية لتوصيات مبنية على الأداء. تأكدي من منح صلاحية Insights.':'ما في ريلز متاحة بعد.'));
    $('cs-insights-status').textContent=`تم تحميل ${reels.length} ريلز، ${summary.measured} منها لديها بيانات مشاهدات. العلامة — تعني أن المقياس غير متاح. آخر تحديث: ${new Date(payload.fetched_at).toLocaleString('ar')}`;
  }
  $('cs-fetch')?.addEventListener('click',async()=>{if(fetching)return;fetching=true;$('cs-fetch').disabled=true;$('cs-insights-status').textContent='جاري قراءة بيانات الريلز الفعلية من إنستغرام…';try{const r=await fetch(root.dataset.insightsUrl,{headers:{Accept:'application/json'}}), data=await r.json();if(!r.ok)throw new Error(data.message||'تعذر إحضار البيانات.');renderInsights(data);}catch(e){$('cs-insights-status').textContent=e.message||'تعذر قراءة البيانات.';}finally{fetching=false;$('cs-fetch').disabled=false;}});
})();
