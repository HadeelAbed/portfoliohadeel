<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}" data-theme="light">
<head>
    <meta charset="UTF-8">
    <script>try { var theme = localStorage.getItem('portfolio-theme-v3'); if (theme === 'dark' || theme === 'light') document.documentElement.dataset.theme = theme; } catch (e) {}</script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        // صورة المشاركة ثابتة وخاصة بالبورتفوليو، حتى لا تظهر صورة مشروع/موقع آخر في معاينة الرابط
        $ogImage = asset('/og-image.jpg');
        $catTitle = $category == 'programming' ? __('page_programming_projects') : __('page_design_projects');
        $catName = $category == 'programming' ? 'برمجة | Programming' : 'تصميم | Design';
    @endphp
    <title>{{ $catTitle }} | {{ __('logo_name') }}</title>
    <meta name="description" content="{{ $category == 'programming' ? (app()->getLocale() == 'ar' ? 'أبرز مشاريع البرمجة لهديل عبد — تطبيقات ويب متكاملة وأنظمة إدارة بيانات مبنية بـ Laravel و PHP و MySQL.' : 'Hadeel Abed\'s featured programming projects — full-stack web apps and data-management systems built with Laravel, PHP and MySQL.') : (app()->getLocale() == 'ar' ? 'أبرز تصاميم الجرافيك لهديل عبد — بوستات سوشيال ميديا وهويات بصرية باستخدام فوتوشوب وإليستريتور وكانفا.' : 'Hadeel Abed\'s featured graphic design work — social media posts and brand identities crafted with Photoshop, Illustrator and Canva.') }}" />
    <meta name="robots" content="index, follow, max-image-preview:large" />
    <meta name="theme-color" content="#f2efe9" />
    <meta name="application-name" content="هديل عبد أبو صفية | Portfolio" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=3" />
    <link rel="canonical" href="{{ url('/projects/' . $category) }}" />
    <link rel="alternate" hreflang="ar" href="{{ url('/projects/' . $category) }}" />
    <link rel="alternate" hreflang="en" href="{{ url('/projects/' . $category . '?lang=en') }}" />
    <link rel="alternate" hreflang="x-default" href="{{ url('/projects/' . $category) }}" />

    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Hadeel Abed | Portfolio" />
    <meta property="og:title" content="{{ $catTitle }} | Hadeel Abed" />
    <meta property="og:description" content="{{ $category == 'programming' ? 'Web applications & systems built with Laravel, PHP and MySQL.' : 'Graphic design portfolio — social posts & brand identity.' }}" />
    <meta property="og:url" content="{{ url('/projects/' . $category) }}" />
    <meta property="og:locale" content="ar_AR" />
    <meta property="og:locale:alternate" content="en_US" />
    <meta property="og:image" content="{{ $ogImage }}" />
    <meta property="og:image:secure_url" content="{{ $ogImage }}" />
    <meta property="og:image:type" content="image/jpeg" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:image:alt" content="{{ $catTitle }}" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:image" content="{{ $ogImage }}" />

    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@type": "CollectionPage",
        "name": "{{ $catTitle }}",
        "url": "{{ url('/projects/' . $category) }}",
        "isPartOf": { "@type": "WebSite", "url": "{{ url('/') }}", "name": "Hadeel Abed | Portfolio" },
        "about": "{{ $catName }}"
    }
    </script>

    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@type": "BreadcrumbList",
        "itemListElement": [
            { "@@type": "ListItem", "position": 1, "name": "{{ __('home') }}", "item": "{{ url('/') }}" },
            { "@@type": "ListItem", "position": 2, "name": "{{ $catTitle }}", "item": "{{ url('/projects/' . $category) }}" }
        ]
    }
    </script>

    <link rel="preload" href="{{ asset('fonts/thmanyah/thmanyah-sans-Regular.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/thmanyah/thmanyah-sans-Bold.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" media="print" onload="this.media='all'">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    </noscript>
    @include('partials.thmanyah-fonts')
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --bg: #191317;
            --fg: #f5ecee;
            --card: #211a1f;
            --card-fg: #f5ecee;
            --primary: #e2a4b0;
            --primary-rgb: 226, 164, 176;
            --muted: #2a2227;
            --muted-fg: #ab98a1;
            --border: #3a2f35;
            --glass-bg: rgba(33, 26, 31, 0.6);
            --glass-border: rgba(226, 164, 176, 0.12);
            --font: 'Thmanyah Sans', 'Tajawal', 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
            --font-display: 'Thmanyah Serif Display', 'Thmanyah Sans', 'Tajawal', serif;
        }
        [data-theme="light"] {
            --bg: #faf5f3;
            --fg: #463a40;
            --card: #ffffff;
            --card-fg: #463a40;
            --primary: #9f576f;
            --primary-rgb: 159, 87, 111;
            --muted: #f6eeed;
            --muted-fg: #8d7c83;
            --border: #ecdde0;
            --glass-bg: rgba(255, 255, 255, 0.72);
            --glass-border: rgba(159, 87, 111, 0.14);
        }
        html { scroll-behavior: smooth; }
        body { font-family: var(--font); background: var(--bg); color: var(--fg); min-height: 100vh; overflow-x: hidden; line-height: 1.6; }
        [data-theme="dark"] body { background-image: radial-gradient(circle at top right, rgba(226,164,176,0.14) 0%, transparent 60%), radial-gradient(circle at bottom left, rgba(158,82,104,0.1) 0%, transparent 50%); }
        ::selection { background: rgba(var(--primary-rgb),0.3); }
        a { text-decoration: none; color: inherit; }

        .glass-panel { background: var(--glass-bg); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px); border: 1px solid var(--glass-border); }
        .text-gradient-primary { background: linear-gradient(135deg, #eeaebb 0%, #c47d92 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .container { max-width: 1280px; margin: 0 auto; padding: 0 24px; }

        /* HEADER */
        .header { position: fixed; top: 24px; left: 0; right: 0; z-index: 50; display: flex; justify-content: center; padding: 0 16px; transition: transform 0.3s ease; }
        .header.hidden { transform: translateY(-120px); }
        .header-inner { width: 100%; max-width: 1280px; border-radius: 2rem; display: flex; align-items: center; justify-content: space-between; padding: 16px 24px; box-shadow: 0 4px 30px rgba(0,0,0,0.1); }
        .logo { display: flex; align-items: center; gap: 12px; cursor: pointer; }
        .logo-icon { width: 36px; height: 36px; border-radius: 12px; background: linear-gradient(135deg, #a5576d, var(--primary), #e2a4b0); padding: 1px; display: flex; align-items: center; justify-content: center; }
        .logo-icon-inner { width: 100%; height: 100%; background: var(--bg); border-radius: 11px; display: flex; align-items: center; justify-content: center; }
        .logo-icon-inner span { font-weight: 800; font-size: 11px; letter-spacing: -0.5px; background: linear-gradient(135deg, #eeb4c0, #c98a9c); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .logo-text { display: flex; flex-direction: column; }
        .logo-name { font-weight: 800; font-size: 14px; color: var(--fg); }
        .logo-sub { font-size: 9px; font-weight: 700; color: var(--muted-fg); letter-spacing: 2px; text-transform: uppercase; margin-top: 1px; }
        .header-right { display: flex; align-items: center; gap: 8px; }
        .back-link { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 9999px; font-size: 13px; font-weight: 500; color: var(--muted-fg); border: 1px solid var(--border); transition: all 0.2s; }
        .back-link:hover { color: var(--fg); border-color: var(--primary); }
        .theme-toggle { width: 36px; height: 36px; border-radius: 12px; border: 1px solid var(--border); background: var(--card); color: var(--fg); cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 16px; transition: all 0.2s; }
        .theme-toggle:hover { border-color: var(--primary); color: var(--primary); }
        .theme-toggle i { font-size: 14px; }
        .theme-toggle .fa-moon { display: none; }
        [data-theme="light"] .theme-toggle .fa-sun { display: none; }
        [data-theme="light"] .theme-toggle .fa-moon { display: inline-block; }
        .lang-btn { padding: 6px 14px; border-radius: 9999px; border: 1px solid var(--border); background: var(--card); color: var(--primary); font-size: 11px; font-weight: 700; font-family: monospace; transition: all 0.2s; text-decoration: none; }
        .lang-btn:hover { border-color: var(--primary); }

        /* HERO */
        .page-hero { padding: 140px 0 60px; position: relative; overflow: hidden; }
        .page-hero::before { content: ''; position: absolute; inset: 0; opacity: 0.3; background-image: radial-gradient(circle, var(--muted-fg) 1px, transparent 1px); background-size: 24px 24px; pointer-events: none; }
        .page-hero-content { position: relative; z-index: 10; text-align: center; }
        .hero-badge { display: inline-flex; align-items: center; gap: 10px; padding: 6px 16px; border-radius: 9999px; border: 1px solid rgba(var(--primary-rgb),0.15); font-size: 12px; font-weight: 500; color: var(--muted-fg); margin-bottom: 24px; }
        .hero-badge .dot { width: 8px; height: 8px; border-radius: 50%; background: #22c55e; animation: ping 1.5s cubic-bezier(0,0,0.2,1) infinite; }
        @keyframes ping { 75%,100% { transform: scale(2); opacity: 0; } }
        .page-hero h1 { font-size: clamp(2.5rem, 5vw, 4rem); font-weight: 900; letter-spacing: -0.03em; margin-bottom: 12px; }
        .page-hero h1 .name { background: linear-gradient(135deg, #f3b2c2, #d88ba0, #f4a9be); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .page-hero p { font-size: 18px; color: var(--muted-fg); max-width: 540px; margin: 0 auto; }

        /* PROJECT GRID */
        .projects-section { padding: 0 0 96px; }
        .projects-grid { display: grid; grid-template-columns: repeat(12, 1fr); gap: 24px; }
        .project-card { position: relative; border-radius: 2.25rem; overflow: hidden; box-shadow: 0 25px 50px rgba(0,0,0,0.15); border: 1px solid rgba(255,255,255,0.1); display: block; transition: transform 0.3s; cursor: pointer; }
        .project-card:hover { transform: translateY(-4px); }
        .project-card.col-7 { grid-column: span 7; height: 420px; }
        .project-card.col-5 { grid-column: span 5; height: 420px; }
        .project-bg { position: absolute; inset: 0; background: #0a0a0a; }
        .project-bg img { width: 100%; height: 100%; object-fit: cover; object-position: top center; opacity: 0.8; transition: all 0.7s; }
        .project-card:hover .project-bg img { transform: scale(1.05); opacity: 1; }
        .project-bg::after { content: ''; position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.9), rgba(0,0,0,0.4), transparent); }
        .project-info { position: absolute; inset: 0; padding: 32px; display: flex; flex-direction: column; justify-content: flex-end; }
        .project-info-inner { display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; transform: translateY(8px); transition: transform 0.3s; }
        .project-card:hover .project-info-inner { transform: translateY(0); }
        .project-title { font-size: clamp(1.5rem, 3vw, 1.875rem); font-weight: 800; color: #fff; letter-spacing: -0.02em; margin-bottom: 8px; }
        .project-subtitle { font-size: 14px; font-weight: 500; color: rgba(255,255,255,0.8); }
        .project-tags { display: flex; gap: 6px; flex-wrap: wrap; margin-top: 12px; }
        .project-tag { font-size: 11px; font-weight: 600; padding: 4px 10px; border-radius: 9999px; background: rgba(var(--primary-rgb),0.2); border: 1px solid rgba(var(--primary-rgb),0.3); color: #b96d88; }
        .project-arrow { width: 48px; height: 48px; border-radius: 50%; background: rgba(255,255,255,0.2); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.3); display: flex; align-items: center; justify-content: center; flex-shrink: 0; transform: rotate(45deg); transition: all 0.3s; }
        .project-card:hover .project-arrow { transform: rotate(0deg); background: #fff; color: #000; }
        .project-arrow svg { width: 24px; height: 24px; color: #fff; transition: color 0.3s; }
        .project-card:hover .project-arrow svg { color: #000; }
        .project-placeholder { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, var(--card), var(--muted)); }
        .project-placeholder i { font-size: 4rem; color: var(--muted-fg); opacity: 0.3; }

        /* --- نسخة فاخرة من كروت المعرض (نفس الرئيسية) --- */
        .projects-grid { gap: 22px; }
        .project-card {
            border-radius: 22px; border-color: var(--border);
            transition: transform .5s var(--ease), box-shadow .5s var(--ease), border-color .5s var(--ease);
        }
        .project-card:hover {
            transform: translateY(-6px);
            border-color: rgba(var(--primary-rgb), .45);
            box-shadow: 0 34px 64px rgba(37, 21, 29, .22), 0 0 0 1px rgba(var(--primary-rgb), .1);
        }
        .project-card.feature { grid-column: span 12; height: clamp(340px, 44vw, 520px); }
        .project-card.col-6 { grid-column: span 6; height: clamp(300px, 31vw, 380px); }
        @media (max-width: 900px) {
            .project-card.feature, .project-card.col-6 { grid-column: span 12; height: 330px; }
        }

        .project-bg img { opacity: .85; transition: transform .9s var(--ease), opacity .5s var(--ease); }
        .project-card:hover .project-bg img { transform: scale(1.06); opacity: 1; }
        .project-bg::after {
            background: linear-gradient(to top, rgba(10, 7, 9, .95) 0%, rgba(10, 7, 9, .55) 40%, rgba(10, 7, 9, .14) 72%, rgba(10, 7, 9, 0) 100%);
        }

        .project-index {
            position: absolute; top: 20px; inset-inline-start: 22px; z-index: 6;
            font-size: 11px; font-weight: 700; letter-spacing: .22em;
            color: rgba(255, 255, 255, .78); text-shadow: 0 1px 14px rgba(0, 0, 0, .55);
        }
        .project-kind {
            position: absolute; top: 15px; inset-inline-end: 18px; z-index: 6;
            display: inline-flex; align-items: center; gap: 7px;
            padding: 6px 13px; border-radius: 999px;
            font-size: 10.5px; font-weight: 700; letter-spacing: .04em;
            background: rgba(255, 255, 255, .13); border: 1px solid rgba(255, 255, 255, .26);
            color: #fff; backdrop-filter: blur(10px);
        }
        .project-kind i { font-size: 10px; opacity: .9; }
        .project-card.no-image .project-index { color: var(--muted-fg); text-shadow: none; }
        .project-card.no-image .project-kind {
            background: rgba(var(--primary-rgb), .1); border-color: rgba(var(--primary-rgb), .28); color: var(--primary);
        }

        .project-title { font-size: clamp(1.35rem, 2.2vw, 2rem); line-height: 1.15; }
        .project-card.feature .project-title { font-size: clamp(1.75rem, 3.2vw, 2.6rem); }
        .project-subtitle { max-width: 58ch; line-height: 1.6; }
        .project-info-inner { transform: none; }

        .project-actions { display: flex; align-items: center; gap: 14px; flex-shrink: 0; }
        .project-cta {
            font-size: 12px; font-weight: 700; letter-spacing: .02em; color: #fff; white-space: nowrap;
            opacity: 0; transform: translateX(8px); transition: opacity .35s var(--ease), transform .35s var(--ease);
        }
        .project-card:hover .project-cta { opacity: 1; transform: none; }
        .project-arrow { width: 52px; height: 52px; }
        .project-card:hover .project-arrow { background: var(--primary); border-color: var(--primary); }
        .project-card:hover .project-arrow svg { color: #fff; }
        .project-card.no-image .project-cta { color: var(--primary); }
        .project-card.feature .project-info { padding: 40px; }

        .project-card.no-image .project-title { color: var(--fg); }
        .project-card.no-image .project-subtitle { color: var(--muted-fg); }
        .project-card.no-image .project-arrow { background: rgba(var(--primary-rgb), 0.12); border-color: rgba(var(--primary-rgb), 0.3); }
        .project-card.no-image .project-arrow svg { color: var(--primary); }

        .project-pdf-badge {
            position: absolute; top: 16px; inset-inline-start: 16px; z-index: 5;
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 11px; font-weight: 700; letter-spacing: 0.04em;
            padding: 6px 12px; border-radius: 9999px;
            background: rgba(0, 0, 0, 0.55); backdrop-filter: blur(8px);
            color: #fff; border: 1px solid rgba(255, 255, 255, 0.25);
        }
        .project-pdf-badge i { color: #f87171; }
        .project-card.no-image .project-pdf-badge { background: rgba(var(--primary-rgb), 0.12); color: var(--primary); border-color: rgba(var(--primary-rgb), 0.3); }
        .project-card.no-image .project-pdf-badge i { color: var(--primary); }

        /* EMPTY */
        .empty-state { grid-column: span 12; text-align: center; padding: 96px 24px; color: var(--muted-fg); }
        .empty-state i { font-size: 3rem; display: block; margin-bottom: 16px; opacity: 0.3; }

        /* MODAL */
        .modal-overlay { position: fixed; inset: 0; z-index: 9999; background: rgba(0,0,0,0.6); backdrop-filter: blur(12px); display: none; align-items: center; justify-content: center; padding: 24px; }
        .modal-overlay.active { display: flex; }
        .modal-card { background: var(--card); border: 1px solid var(--border); border-radius: 2rem; max-width: 640px; width: 100%; max-height: 85vh; overflow-y: auto; position: relative; transform: translateY(20px) scale(0.95); transition: all 0.4s cubic-bezier(0.16,1,0.3,1); }
        .modal-overlay.active .modal-card { transform: translateY(0) scale(1); }
        .modal-card::-webkit-scrollbar { width: 4px; }
        .modal-card::-webkit-scrollbar-thumb { background: var(--primary); border-radius: 2px; }
        .modal-close { position: absolute; top: 16px; right: 16px; z-index: 10; width: 40px; height: 40px; border-radius: 12px; border: 1px solid var(--border); background: var(--card); color: var(--muted-fg); display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 16px; transition: all 0.2s; }
        .modal-close:hover { border-color: var(--primary); color: var(--primary); }
        .lb-overlay { position: fixed; inset: 0; z-index: 10000; background: rgba(0,0,0,0.94); display: none; align-items: center; justify-content: center; }
        .lb-overlay.active { display: flex; }
        .lb-img { max-width: 92vw; max-height: 92vh; object-fit: contain; border-radius: 12px; box-shadow: 0 40px 100px rgba(0,0,0,0.6); }
        .lb-close { position: absolute; top: 20px; right: 20px; width: 44px; height: 44px; border-radius: 50%; background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.25); color: #fff; font-size: 18px; cursor: pointer; z-index: 2; transition: all 0.2s; }
        .lb-close:hover { background: rgba(255,255,255,0.25); }
        .lb-nav { position: absolute; top: 50%; transform: translateY(-50%); width: 48px; height: 48px; border-radius: 50%; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.25); color: #fff; font-size: 18px; cursor: pointer; z-index: 2; transition: all 0.2s; }
        .lb-prev { left: 20px; }
        .lb-next { right: 20px; }
        .lb-nav:hover { background: rgba(255,255,255,0.25); }
        .lb-counter { position: absolute; bottom: 24px; left: 50%; transform: translateX(-50%); color: rgba(255,255,255,0.7); font-size: 14px; font-family: ui-monospace, monospace; letter-spacing: 0.05em; }
        @media (max-width: 640px) { .lb-prev { left: 8px; } .lb-next { right: 8px; } }
        .modal-thumbs { display: flex; gap: 8px; padding: 0; flex-wrap: wrap; }
        .modal-thumb { width: 86px; height: 60px; object-fit: cover; border-radius: 10px; cursor: pointer; border: 2px solid var(--border); opacity: 0.7; transition: all 0.2s; }
        .modal-thumb:hover { opacity: 1; border-color: var(--primary); }
        .modal-body { padding: 32px; }
        .modal-tags { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px; }
        .modal-tag { font-size: 11px; font-weight: 600; padding: 4px 12px; border-radius: 9999px; background: rgba(var(--primary-rgb),0.1); border: 1px solid rgba(var(--primary-rgb),0.3); color: var(--primary); }
        .modal-title { font-size: 1.5rem; font-weight: 800; margin-bottom: 12px; letter-spacing: -0.02em; }
        .modal-desc { color: var(--muted-fg); font-size: 15px; line-height: 1.7; margin-bottom: 24px; white-space: pre-line; text-align: start; }
        .modal-actions { display: flex; gap: 12px; flex-wrap: wrap; }
        .modal-btn { display: inline-flex; align-items: center; gap: 8px; padding: 0 24px; height: 44px; border-radius: 9999px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.3s; border: none; }
        .modal-btn.primary { background: var(--primary); color: #fff; box-shadow: 0 0 20px rgba(var(--primary-rgb),0.3); }
        .modal-btn.primary:hover { box-shadow: 0 0 30px rgba(var(--primary-rgb),0.5); transform: translateY(-2px); }
        .modal-btn.outline { background: transparent; color: var(--fg); border: 1px solid var(--border); }
        .modal-btn.outline:hover { border-color: var(--primary); color: var(--primary); }

        @media (max-width: 768px) {
            .projects-grid { grid-template-columns: 1fr; }
            .project-card.col-7, .project-card.col-5 { grid-column: span 1; height: 300px; }
            .modal-card { margin: 16px; }
        }

        /* ============ خط ثمانية: التطبيق على الصفحة ============ */
        body, button, input, textarea, select { font-family: var(--font); }
        .page-hero h1, .project-title, .modal-title { font-family: var(--font-display); }
        [dir="rtl"] .page-hero h1,
        [dir="rtl"] .modal-title { letter-spacing: 0; }

        /* شعار الموقع */
        .logo-icon { width: 40px; height: 40px; padding: 0; background: none; border-radius: 0; overflow: visible; }
        .logo-icon img { width: 100%; height: 100%; object-fit: contain; }
        .logo-icon .mark-light { display: none; }
        [data-theme="light"] .logo-icon .mark-dark { display: none; }
        [data-theme="light"] .logo-icon .mark-light { display: block; }

        :focus-visible { outline: 2px solid var(--primary); outline-offset: 3px; border-radius: 6px; }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/hadeel-brand.css') }}?v=6">
    <link rel="icon" type="image/svg+xml" sizes="any" href="{{ asset('brand/hadeel-dove.svg') }}?v=3">
</head>
<body>
    <!-- HEADER -->
    <header class="header glass-panel" id="header">
        <div class="header-inner">
            <a href="/" class="logo">
                <span class="logo-icon">
                    <img src="{{ asset('brand/hadeel-dove.svg') }}" alt="شعار {{ __('logo_name') }}" width="45" height="54" />
                </span>
                <div class="logo-text">
                    <span class="logo-name">{{ __('logo_name') }}</span>
                    <span class="logo-sub">Portfolio</span>
                </div>
            </a>
            <div class="header-right">
                <a href="/" class="back-link"><i class="fas fa-arrow-left"></i>{{ __('page_home') }}</a>
                <button class="theme-toggle" onclick="toggleTheme()" aria-label="Toggle theme"><i class="fas fa-sun"></i><i class="fas fa-moon"></i></button>
                @if(app()->getLocale() == 'ar')
                    <a href="{{ url('/en/projects/' . $category) }}" class="lang-btn">EN</a>
                @else
                    <a href="{{ url('/projects/' . $category) }}" class="lang-btn">AR</a>
                @endif
            </div>
        </div>
    </header>

    <!-- HERO -->
    <section class="page-hero">
        <div class="container page-hero-content">
            <div class="hero-badge fade-in">
                <span class="dot"></span>
                {{ $category == 'programming' ? __('page_programming_projects') : __('page_design_projects') }}
            </div>
            <h1 class="fade-in">{{ __('page_projects_title') }} <span class="name text-gradient-primary">{{ $category == 'programming' ? __('programming_projects') : __('design_projects') }}</span></h1>
            <p class="fade-in">{{ $category == 'programming' ? __('page_programming_desc') : __('page_design_desc') }}</p>
        </div>
    </section>

    <!-- PROJECTS -->
    <section class="projects-section">
        <div class="container">
            <div class="projects-grid">
                @forelse($projects as $index => $project)
                    @php
                        $gallery = collect();
                        if ($project->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($project->image)) {
                            $gallery->push(\App\Support\Media::url($project->image));
                        }
                        foreach (($project->images ?? []) as $gImg) {
                            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($gImg)) {
                                $gallery->push(\App\Support\Media::url($gImg));
                            }
                        }
                        $isPrimary = $index === 0;
                    @endphp
                    <div class="project-card col-6 fade-in @if($gallery->isEmpty())no-image @endif" @if($isPrimary) data-primary="1" @endif
                         onclick="openModal(this)"
                         data-category="{{ $project->category }}"
                         data-title-ar="{{ $project->title_ar }}"
                         data-title-en="{{ $project->title_en }}"
                         data-desc-ar="{{ $project->description_ar }}"
                         data-desc-en="{{ $project->description_en }}"
                         data-tags-ar="{{ $project->tags_ar }}"
                         data-tags-en="{{ $project->tags_en }}"
                         data-gallery='{{ $gallery->isNotEmpty() ? json_encode($gallery->values()->all()) : '[]' }}'
                         data-link="{{ $project->link }}"
                         data-github="{{ $project->github_link }}"
                         data-pdf="{{ $project->pdf ? asset('uploads/' . $project->pdf) : '' }}">
                        <span class="project-index">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="project-kind"><i class="fas fa-{{ $category == 'programming' ? 'code' : 'palette' }}"></i>{{ $category == 'programming' ? __('programming_projects') : __('design_projects') }}</span>
                        @if($project->pdf)
                            <div class="project-pdf-badge"><i class="fas fa-file-pdf"></i> PDF</div>
                        @endif
                        @if($gallery->isNotEmpty())
                            <div class="project-bg">
                                <img src="{{ $gallery->first() }}" alt="{{ $project->title }}" loading="{{ $isPrimary ? 'eager' : 'lazy' }}" decoding="async">
                            </div>
                        @else
                            <div class="project-placeholder"><i class="fas fa-{{ $category == 'programming' ? 'code' : 'palette' }}"></i></div>
                        @endif
                        <div class="project-info">
                            <div class="project-info-inner">
                                <div>
                                    <h3 class="project-title">{{ $project->title }}</h3>
                                    <p class="project-subtitle">{{ \Illuminate\Support\Str::limit($project->description, 130) }}</p>
                                    @php $tags = $project->tags; @endphp
                                    @if(!empty($tags))
                                        <div class="project-tags">
                                            @foreach(explode(',', $tags) as $tag)
                                                <span class="project-tag">{{ trim($tag) }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                                <div class="project-actions">
                                    <span class="project-cta">{{ app()->getLocale() == 'ar' ? 'عرض المشروع' : 'View project' }}</span>
                                    <div class="project-arrow">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state fade-in">
                        <i class="fas fa-folder-open"></i>
                        <p>{{ __('no_projects') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- MODAL -->
    <div class="modal-overlay" id="projectModal">
        <div class="modal-card">
            <button class="modal-close" onclick="closeModal()"><i class="fas fa-times"></i></button>
<div class="modal-body" style="padding-top:56px;">
            <div class="modal-tags" id="modalTags"></div>
            <h2 class="modal-title" id="modalTitle"></h2>
            <p class="modal-desc" id="modalDesc"></p>
            <div class="modal-actions" id="modalActions"></div>
            <div id="modalEmbed" style="display:none;margin:16px 0 8px;"></div>
        </div>
        <div id="modalThumbsWrap" style="display:none;padding:0 32px 32px;">
            <div style="font-size:12px;font-weight:600;color:var(--muted-fg);margin-bottom:10px;" id="modalThumbsLabel"></div>
            <div id="modalThumbs" class="modal-thumbs"></div>
        </div>
        </div>
    </div>

    <!-- LIGHTBOX -->
    <div class="lb-overlay" id="lightbox">
        <button class="lb-close" onclick="closeLightbox()"><i class="fas fa-times"></i></button>
        <button class="lb-nav lb-prev" onclick="lbStep(-1)"><i class="fas fa-chevron-left"></i></button>
        <img class="lb-img" id="lightboxImg" src="" alt="Full image">
        <button class="lb-nav lb-next" onclick="lbStep(1)"><i class="fas fa-chevron-right"></i></button>
        <div class="lb-counter" id="lbCounter"></div>
    </div>

    <!-- PDF VIEWER -->
    <div id="pdfViewer" style="position:fixed;inset:0;z-index:10002;background:rgba(5,4,7,0.92);backdrop-filter:blur(10px);display:none;flex-direction:column;padding:18px;">
        <div style="max-width:1100px;width:100%;margin:0 auto;display:flex;align-items:center;justify-content:space-between;gap:12px;padding-bottom:14px;">
            <div style="display:flex;align-items:center;gap:10px;color:#fff;font-weight:700;font-size:15px;min-width:0;">
                <i class="fas fa-file-pdf" style="color:#f87171;flex-shrink:0;"></i>
                <span id="pdfTitle" style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"></span>
            </div>
            <div style="display:flex;gap:10px;align-items:center;flex-shrink:0;">
                <button onclick="closePdf()" style="width:40px;height:40px;border-radius:10px;background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.25);color:#fff;cursor:pointer;font-size:16px;"><i class="fas fa-times"></i></button>
            </div>
        </div>
        <div style="flex:1;min-height:0;background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 30px 80px rgba(0,0,0,0.5);max-width:1100px;width:100%;margin:0 auto;">
            <iframe id="pdfFrame" src="" style="display:block;width:100%;height:100%;border:0;"></iframe>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 700, once: true, offset: 50 });
        const isAr = {{ app()->getLocale() == 'ar' ? 'true' : 'false' }};

        // First card becomes a full-width feature only when its cover is wide enough (never upscaled).
        function promoteWideCovers() {
            document.querySelectorAll('.project-card[data-primary="1"] img').forEach(function(img) {
                var card = img.closest('.project-card');
                if (!card || card.classList.contains('feature')) return;
                var check = function() {
                    if (img.naturalWidth >= 1100) {
                        card.classList.remove('col-6');
                        card.classList.add('feature');
                    }
                };
                if (img.complete) { check(); } else { img.addEventListener('load', check, { once: true }); }
            });
        }
        document.addEventListener('DOMContentLoaded', promoteWideCovers);

        function isBehanceUrl(u) {
            if (!u) return false;
            try { const url = new URL(u); return /(^|\.)behance\.net$/i.test(url.hostname) && url.pathname.indexOf('/gallery/') !== -1; } catch(e) { return false; }
        }

        function toggleTheme() {
            const html = document.documentElement;
            const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', next);
            try { localStorage.setItem('portfolio-theme-v3', next); } catch (e) {}
        }

        let currentGallery = [];
        function openModal(el) {
            document.getElementById('modalTitle').textContent = isAr ? el.dataset.titleAr : el.dataset.titleEn;
            currentPdf = el.dataset.pdf || '';
            document.getElementById('modalDesc').textContent = isAr ? el.dataset.descAr : el.dataset.descEn;
            const tags = isAr ? (el.dataset.tagsAr || '') : (el.dataset.tagsEn || '');
            document.getElementById('modalTags').innerHTML = tags ? tags.split(',').map(t => '<span class="modal-tag">' + t.trim() + '</span>').join('') : '';

            try { currentGallery = JSON.parse(el.dataset.gallery || '[]') || []; } catch(e) { currentGallery = []; }
            const wrap = document.getElementById('modalThumbsWrap');
            const label = document.getElementById('modalThumbsLabel');
            const thumbs = document.getElementById('modalThumbs');
            if (currentGallery.length) {
                wrap.style.display = 'block';
                label.textContent = isAr ? 'صور المشروع' : 'Project images';
                thumbs.innerHTML = currentGallery.map((src, i) => '<img class="modal-thumb" src="' + src + '" alt="Project ' + (i + 1) + '" onclick="openLightbox(' + i + ')">').join('');
            } else {
                wrap.style.display = 'none';
                thumbs.innerHTML = '';
            }

            let a = '';
            if (el.dataset.link) a += '<a href="' + el.dataset.link + '" target="_blank" class="modal-btn primary"><i class="fas fa-arrow-up-right"></i>' + (isAr ? 'عرض المشروع' : 'View Project') + '</a>';
            if (el.dataset.github) a += '<a href="' + el.dataset.github + '" target="_blank" class="modal-btn outline"><i class="fab fa-github"></i>' + (isAr ? 'الكود' : 'Code') + '</a>';
            if (el.dataset.pdf) a += '<button onclick="openPdf()" class="modal-btn outline"><i class="fas fa-file-pdf"></i>' + (isAr ? 'ملف PDF' : 'PDF') + '</button>';
            if (currentGallery.length) a += '<button onclick="openLightbox(0)" class="modal-btn outline"><i class="fas fa-images"></i>' + (isAr ? 'عرض صور المشروع' : 'View Images') + '</button>';
            document.getElementById('modalActions').innerHTML = a;

            const embed = document.getElementById('modalEmbed');
            if (isBehanceUrl(el.dataset.link)) {
                const cover = currentGallery[0] || '';
                const cardBg = (isAr ? 'الشكل الكامل للمشروع موجود على بيهانس' : 'Full project available on Behance');
                embed.style.display = 'block';
                embed.innerHTML =
                    '<div style="font-size:12px;font-weight:700;color:var(--muted-fg);margin-bottom:8px;letter-spacing:0.04em;">' + (isAr ? 'مشروع على بيهانس' : 'Behance project') + '</div>' +
                    '<div style="border:1px solid var(--border);border-radius:12px;overflow:hidden;background:var(--card);">' +
                        (cover ? '<a href="' + el.dataset.link + '" target="_blank" rel="noopener" style="display:block;"><img src="' + cover + '" alt="" style="display:block;width:100%;height:220px;object-fit:cover;" loading="lazy"></a>' : '') +
                        '<div style="padding:14px 16px;display:flex;align-items:center;gap:10px;flex-wrap:wrap;justify-content:space-between;">' +
                            '<span style="font-size:13px;font-weight:600;color:var(--muted-fg);">' + cardBg + '</span>' +
                            '<a href="' + el.dataset.link + '" target="_blank" rel="noopener" style="display:inline-flex;align-items:center;gap:8px;color:#fff;background:var(--primary);border-radius:10px;padding:9px 16px;font-size:13px;font-weight:700;text-decoration:none;"><i class="fab fa-behance"></i> ' + (isAr ? 'افتح على بيهانس' : 'Open on Behance') + '</a>' +
                        '</div>' +
                    '</div>';
            } else {
                embed.style.display = 'none';
                embed.innerHTML = '';
            }

            document.getElementById('projectModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        let lbIndex = 0;
        function openLightbox(i) {
            if (!currentGallery.length) return;
            lbIndex = i;
            document.getElementById('lightboxImg').src = currentGallery[lbIndex];
            document.getElementById('lbCounter').textContent = (lbIndex + 1) + ' / ' + currentGallery.length;
            document.getElementById('lightbox').classList.add('active');
        }
        function lbStep(d) {
            lbIndex = (lbIndex + d + currentGallery.length) % currentGallery.length;
            document.getElementById('lightboxImg').src = currentGallery[lbIndex];
            document.getElementById('lbCounter').textContent = (lbIndex + 1) + ' / ' + currentGallery.length;
        }
        function closeLightbox() { document.getElementById('lightbox').classList.remove('active'); }
        document.getElementById('lightbox').addEventListener('click', e => { if (e.target === e.currentTarget) closeLightbox(); });

        function closeModal() {
            document.getElementById('projectModal').classList.remove('active');
            document.body.style.overflow = '';
        }
        document.getElementById('projectModal').addEventListener('click', e => { if (e.target === e.currentTarget) closeModal(); });

        let currentPdf = '';
        function openPdf() {
            if (!currentPdf) return;
            document.getElementById('pdfTitle').textContent = document.getElementById('modalTitle').textContent;
            document.getElementById('pdfFrame').src = currentPdf;
            document.getElementById('pdfViewer').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
        function closePdf() {
            document.getElementById('pdfViewer').style.display = 'none';
            document.getElementById('pdfFrame').src = '';
            document.body.style.overflow = '';
        }
        document.getElementById('pdfViewer').addEventListener('click', e => { if (e.target === e.currentTarget) closePdf(); });
        document.addEventListener('keydown', e => {
            const lbOpen = document.getElementById('lightbox').classList.contains('active');
            const pdfOpen = document.getElementById('pdfViewer').style.display === 'flex';
            if (e.key === 'Escape') { if (pdfOpen) closePdf(); else if (lbOpen) closeLightbox(); else closeModal(); }
            if (lbOpen && e.key === 'ArrowLeft') lbStep(-1);
            if (lbOpen && e.key === 'ArrowRight') lbStep(1);
        });

        // Fade in
        const obs = new IntersectionObserver(entries => {
            entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); obs.unobserve(e.target); } });
        }, { threshold: 0.15 });
        document.querySelectorAll('.fade-in').forEach(el => obs.observe(el));

        // Header
        let lastScroll = 0;
        window.addEventListener('scroll', () => {
            const cur = window.scrollY;
            const header = document.getElementById('header');
            if (cur > lastScroll && cur > 80) header.classList.add('hidden');
            else header.classList.remove('hidden');
            lastScroll = cur;
        }, { passive: true });
    </script>
</body>
</html>

