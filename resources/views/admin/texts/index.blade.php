@extends('admin.layout')

@section('title', __('admin_site_texts'))

@section('content')
<style>
    .texts-search { width: 100%; padding: 12px 16px; border: 1px solid var(--border); border-radius: 10px; background: var(--bg-input); color: var(--text-primary); font-size: 14px; margin-bottom: 20px; }
    .texts-row { opacity: 1; }
    .texts-row.hidden-row { display: none; }
    .text-group { margin-bottom: 28px; }
    .text-group-title { font-size: 13px; font-weight: 700; color: var(--accent); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px; display: flex; align-items: center; gap: 8px; }
    .text-group-count { color: var(--text-muted); font-weight: 600; font-size: 11px; background: rgba(107,108,120,0.15); padding: 2px 8px; border-radius: 9999px; }
    .text-item { background: var(--bg-card); border: 1px solid var(--border); border-radius: 12px; padding: 14px; margin-bottom: 12px; }
    .text-item-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 10px; }
    .text-key { font-family: 'Consolas', monospace; font-size: 12px; color: var(--text-secondary); background: rgba(184,106,127,0.1); border: 1px solid rgba(184,106,127,0.25); padding: 3px 8px; border-radius: 6px; }
    .text-customized { width: 8px; height: 8px; border-radius: 50%; background: var(--warning); display: inline-block; margin-inline-start: 6px; }
    .text-fields { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    @media (max-width: 768px) { .text-fields { grid-template-columns: 1fr; } }
    .text-field label { display: block; font-size: 12px; color: var(--text-muted); margin-bottom: 6px; font-weight: 600; }
    .text-field textarea { width: 100%; padding: 10px 12px; border: 1px solid var(--border); border-radius: 10px; background: var(--bg-input); color: var(--text-primary); font-size: 13.5px; font-family: inherit; resize: vertical; line-height: 1.6; box-sizing: border-box; }
    .text-reset { display: flex; align-items: center; gap: 6px; font-size: 12px; color: var(--text-muted); cursor: pointer; }
    .text-reset input { accent-color: var(--danger); }
    .sticky-save { position: sticky; bottom: 0; background: rgba(15,16,20,0.92); backdrop-filter: blur(6px); border-top: 1px solid var(--border); padding: 12px 16px; margin-top: 24px; border-radius: 12px; display: flex; align-items: center; justify-content: space-between; gap: 12px; z-index: 5; }
    .hero-photo-settings { display:grid; grid-template-columns: 148px minmax(0,1fr); align-items:center; gap:22px; padding:22px; margin-bottom:20px; }
    .hero-photo-preview { width:148px; aspect-ratio: 4/5; border:1px solid var(--border); border-radius:18px; background:var(--bg-input); overflow:hidden; display:grid; place-items:center; }
    .hero-photo-preview img { width:100%; height:100%; display:block; object-fit:contain; }
    .hero-photo-settings h2 { font-size:19px; margin:0 0 6px; }
    .hero-photo-settings p { color:var(--text-muted); margin:0 0 14px; font-size:13px; line-height:1.7; }
    .hero-photo-settings input[type=file] { display:block; max-width:100%; color:var(--text-primary); margin-bottom:12px; font:inherit; }
    .hero-photo-actions { display:flex; align-items:center; flex-wrap:wrap; gap:10px; }
    @media(max-width:600px) { .hero-photo-settings { grid-template-columns:1fr; } .hero-photo-preview { width:128px; } }
</style>

<div class="page-header">
    <h1>{{ __('admin_site_texts') }}</h1>
    <div class="page-header-actions">
        <form method="POST" action="{{ route('admin.texts.cv-toggle') }}" style="display:inline-block;margin-inline-end:8px">
            @csrf
            <button type="submit" class="btn btn-sm {{ $cvVisible ? 'btn-success' : 'btn-outline' }}">
                @if($cvVisible) <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:14px;height:14px"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg> {{ __('admin_show_cv_button') }}
                @else <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:14px;height:14px"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg> {{ __('admin_hide_cv_button') }}
                @endif
            </button>
        </form>
        <button type="submit" form="textsForm" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:14px;height:14px"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
            {{ __('admin_texts_save') }}
        </button>
    </div>
</div>

<p style="color:var(--text-muted);font-size:13px;margin-bottom:20px;line-height:1.7">
    {{ __('admin_texts_hint') }}
</p>

<section class="card hero-photo-settings" aria-labelledby="heroPhotoHeading">
    <div class="hero-photo-preview">
        @if($heroPhoto)
            <img src="{{ $heroPhoto }}" alt="صورة البورتفليو الحالية">
        @else
            <span style="color:var(--text-muted);font-size:12px">لا توجد صورة</span>
        @endif
    </div>
    <div>
        <h2 id="heroPhotoHeading">صورة بداية البورتفليو</h2>
        <p>تظهر الصورة بجانب اسمك وتعريفك في الموقع. اختاري صورة شخصية معتدلة الحجم، بصيغة PNG أو JPG أو WebP، حتى 5 ميغابايت.</p>
        <form method="POST" action="{{ route('admin.texts.hero-photo.upload') }}" enctype="multipart/form-data" id="heroPhotoForm">
            @csrf
            <label for="hero_photo" style="display:block;margin-bottom:8px;font-size:13px">اختيار صورة شخصية</label>
            <input type="file" id="hero_photo" name="hero_photo" accept="image/png,image/jpeg,image/webp" required>
            @error('hero_photo') <p role="alert" style="color:var(--danger)">{{ $message }}</p> @enderror
        </form>
        <div class="hero-photo-actions">
            <button type="submit" form="heroPhotoForm" class="btn btn-primary">حفظ الصورة</button>
            @if($heroPhoto)
                <form method="POST" action="{{ route('admin.texts.hero-photo.remove') }}" onsubmit="return confirm('إزالة الصورة من الموقع؟')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline">إزالة الصورة</button>
                </form>
            @endif
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-outline">معاينة البورتفليو</a>
        </div>
    </div>
</section>

<div class="card" style="padding: 20px;">
    <input type="search" id="search" class="texts-search" placeholder="{{ __('admin_texts_search') }}" oninput="filterRows(this.value)" autocomplete="off">

    <form method="POST" action="{{ route('admin.texts.save') }}" id="textsForm" data-save-url="{{ route('admin.texts.save-get') }}">
        @csrf

        @foreach($groups as $group => $rows)
            <div class="text-group" data-group="{{ $group }}">
                <div class="text-group-title">
                    {{ $group }}
                    <span class="text-group-count">{{ count($rows) }}</span>
                </div>

                @foreach($rows as $text)
                    @php $hasCustom = ($text['override_ar'] !== null) || ($text['override_en'] !== null); @endphp
                    <div class="text-item texts-row {{ $hasCustom ? 'has-custom' : '' }}">
                        <div class="text-item-head">
                            <span class="text-key">{{ $text['key'] }}@if($hasCustom)<span class="text-customized" title="{{ __('admin_texts_customized') }}"></span>@endif</span>
                            <label class="text-reset">
                                <input type="checkbox" name="reset[{{ $text['key'] }}]" value="1">
                                {{ __('admin_texts_reset') }}
                            </label>
                        </div>
                        <div class="text-fields">
                            <div class="text-field">
                                <label>🇸🇦 {{ __('admin_texts_ar') }}</label>
                                <textarea name="texts[{{ $text['key'] }}][ar]" rows="{{ max(2, strlen((string)($text['override_ar'] ?? $text['default_ar'] ?? '')) > 60 ? 4 : 2) }}" placeholder="{{ $text['default_ar'] ?? '' }}" data-default="{{ $text['default_ar'] ?? '' }}">{{ $text['override_ar'] ?? $text['default_ar'] }}
</textarea>
                            </div>
                            <div class="text-field">
                                <label>🇬🇧 {{ __('admin_texts_en') }}</label>
                                <textarea name="texts[{{ $text['key'] }}][en]" rows="{{ max(2, strlen((string)($text['override_en'] ?? $text['default_en'] ?? '')) > 60 ? 4 : 2) }}" placeholder="{{ $text['default_en'] ?? '' }}" data-default="{{ $text['default_en'] ?? '' }}">{{ $text['override_en'] ?? $text['default_en'] }}
</textarea>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach

        <div class="sticky-save">
            <span style="font-size:13px;color:var(--text-muted)">{{ __('admin_texts_hint_empty') }}</span>
            <button type="submit" class="btn btn-primary" id="textsSaveBtn">{{ __('admin_texts_save') }}</button>
        </div>
        <div id="textsSaveMsg" role="status" style="display:none;margin-top:12px;padding:12px 16px;border-radius:10px;font-size:14px;font-weight:700;text-align:center;"></div>
    </form>
</div>

<script>
    function filterRows(q) {
        q = q.trim().toLowerCase();
        document.querySelectorAll('.texts-row').forEach(function (row) {
            var hay = '';
            var keyEl = row.querySelector('.text-key');
            if (keyEl) hay += keyEl.textContent;
            row.querySelectorAll('textarea').forEach(function (t) { hay += ' ' + t.value; });
            hay = hay.toLowerCase();
            var visible = !q || hay.indexOf(q) !== -1;
            row.classList.toggle('hidden-row', !visible);
        });
        document.querySelectorAll('.text-group').forEach(function (group) {
            var any = Array.prototype.some.call(group.querySelectorAll('.texts-row'),
                function (r) { return !r.classList.contains('hidden-row'); });
            group.style.display = any ? '' : 'none';
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        var form = document.getElementById('textsForm');
        if (!form) return;
        var saveUrl = form.getAttribute('data-save-url');

        function getSave(path) {
            return fetch(path, {
                method: 'GET',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            }).then(function (r) {
                return r.text();
            }).then(function (t) {
                if (t.trim().charAt(0) !== '{') throw new Error('challenge');
                return JSON.parse(t);
            });
        }

        function attempt(path, tries) {
            return getSave(path).catch(function () {
                if (tries > 1) {
                    return new Promise(function (res) { setTimeout(res, 900); }).then(function () {
                        return attempt(path, tries - 1);
                    });
                }
                throw new Error('waf');
            });
        }

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            var delta = {};

            form.querySelectorAll('textarea[name^="texts["]').forEach(function (t) {
                var m = t.name.match(/^texts\[(.+)\]\[(ar|en)\]$/);
                if (m && t.value !== t.dataset.default) {
                    delta[m[1]] = delta[m[1]] || {};
                    delta[m[1]][m[2]] = t.value;
                }
            });

            form.querySelectorAll('input[name^="reset["]:checked').forEach(function (c) {
                var m = c.name.match(/^reset\[(.+)\]$/);
                if (m) {
                    delta[m[1]] = delta[m[1]] || {};
                    delta[m[1]].reset = true;
                }
            });

            var keys = Object.keys(delta);
            if (!keys.length) { window.location.reload(); return; }

            var seq = Promise.resolve();

            keys.forEach(function (key) {
                seq = seq.then(function () {
                    var q = new URLSearchParams();
                    q.set('texts[' + key + '][ar]', (delta[key].ar || ''));
                    q.set('texts[' + key + '][en]', (delta[key].en || ''));
                    if (delta[key].reset) q.set('reset[' + key + ']', '1');
                    return attempt(saveUrl + '?' + q.toString(), 2);
                });
            });

            seq.then(function () {
                showSave('تم الحفظ بنجاح ✅', true);
                setTimeout(function () { window.location.reload(); }, 900);
            }).catch(function () {
                showSave('حدث خطأ أثناء الحفظ — حاول مجدداً', false);
                setTimeout(function () { form.submit(); }, 900);
            });
        });
    });

    function showSave(msg, ok) {
        var msgEl = document.getElementById('textsSaveMsg');
        var btn = document.getElementById('textsSaveBtn');
        if (msgEl) {
            msgEl.style.display = 'block';
            msgEl.innerHTML = msg;
            msgEl.style.background = ok ? 'rgba(16,185,129,0.14)' : 'rgba(239,68,68,0.14)';
            msgEl.style.border = '1px solid ' + (ok ? 'rgba(16,185,129,0.4)' : 'rgba(239,68,68,0.4)');
            msgEl.style.color = ok ? '#10b981' : '#ef4444';
        }
        if (btn) {
            btn.textContent = ok ? 'تم الحفظ ✅' : 'إعادة المحاولة';
            btn.style.pointerEvents = ok ? 'none' : '';
        }
    }
});
</script>
@endsection
