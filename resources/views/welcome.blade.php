<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}" data-theme="light">
<head>
    <meta charset="UTF-8" />
    @php
        // صورة المشاركة ثابتة وخاصة بالبورتفوليو، حتى لا تظهر صورة مشروع/موقع آخر في معاينة الرابط
        $ogImage = asset('/og-image.jpg');
    @endphp
    <script>
        (function () {
            var t = localStorage.getItem('portfolio-theme-v3');
            if (t === 'light' || t === 'dark') {
                document.documentElement.setAttribute('data-theme', t);
            } else {
                localStorage.setItem('portfolio-theme-v3', document.documentElement.getAttribute('data-theme'));
            }
        })();
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ __('هديل عبد أبو صفية | مطورة ويب ومصممة جرافيك') }}</title>
    <meta name="description" content="{{ app()->getLocale() == 'ar' ? 'هديل عبد أبو صفية — مطورة ويب ومصممة جرافيك من فلسطين. أبني تطبيقات ويب متكاملة وتصاميم بصرية تترك أثرًا باستخدام Laravel و PHP و MySQL مع حس بصري في UI/UX. من الفكرة حتى الإطلاق.' : 'Hadeel Abed Abo Safiya — Full Stack Developer & Graphic Designer from Palestine. I build complete web applications and visual identities with Laravel, PHP, MySQL and a strong eye for UI/UX. From idea to launch.' }}" />
    <meta name="keywords" content="Hadeel Abed, هديل عبد, Full Stack Developer, Laravel, PHP, Graphic Designer, Photoshop, Illustrator, Canva, Palestine, مطورة ويب, مصممة جرافيك" />
    <meta name="author" content="Hadeel Abed Abo Safiya" />
    <meta name="robots" content="index, follow, max-image-preview:large" />
    <meta name="theme-color" content="#f2efe9" />
    <meta name="application-name" content="هديل عبد أبو صفية | Portfolio" />
    <meta name="apple-mobile-web-app-title" content="هديل عبد أبو صفية" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=3" />
    <link rel="canonical" href="{{ url('/') }}" />
    <link rel="alternate" hreflang="ar" href="{{ url('/') }}" />
    <link rel="alternate" hreflang="en" href="{{ url('/en') }}" />
    <link rel="alternate" hreflang="x-default" href="{{ url('/') }}" />

    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Hadeel Abed | Portfolio" />
    <meta property="og:title" content="هديل عبد أبو صفية — مطورة ويب ومصممة جرافيك" />
    <meta property="og:description" content="أبني تطبيقات ويب متكاملة وتصاميم بصرية تترك أثرًا — Laravel، PHP، MySQL، UI/UX، تصميم جرافيك. من الفكرة حتى الإطلاق." />
    <meta property="og:url" content="{{ url('/') }}" />
    <meta property="og:locale" content="ar_AR" />
    <meta property="og:locale:alternate" content="en_US" />
    <meta property="og:image" content="{{ $ogImage }}" />
    <meta property="og:image:secure_url" content="{{ $ogImage }}" />
    <meta property="og:image:type" content="image/jpeg" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:image:alt" content="Hadeel Abed — Full Stack Developer & Graphic Designer" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="هديل عبد أبو صفية | مطورة ويب ومصممة جرافيك" />
    <meta name="twitter:description" content="أبني تطبيقات ويب متكاملة وتصاميم بصرية تترك أثرًا — Laravel، PHP، MySQL، UI/UX، تصميم جرافيك." />
    <meta name="twitter:image" content="{{ $ogImage }}" />

    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@type": "Person",
        "name": "Hadeel Abed Abo Safiya",
        "alternateName": "هديل عبد أبو صفية",
        "jobTitle": "Full Stack Developer & Graphic Designer",
        "url": "{{ url('/') }}",
        "image": "{{ $ogImage }}",
        "email": "mailto:hadeeliug@gmail.com",
        "telephone": "+972594875014",
        "address": { "@type": "PostalAddress", "addressCountry": "PS" },
        "knowsLanguage": ["ar", "en"],
        "sameAs": [
            "https://github.com/HadeelAbed",
            "https://www.linkedin.com/in/hadeel-abo-safiya-a54082288"
        ],
        "knowsAbout": ["Laravel", "PHP", "MySQL", "Full Stack Development", "Graphic Design", "Photoshop", "Illustrator", "Canva"]
    }
    </script>

    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@type": "WebSite",
        "name": "Hadeel Abed | Portfolio",
        "alternateName": "هديل عبد — مطورة ويب ومصممة جرافيك",
        "url": "{{ url('/') }}",
        "inLanguage": ["ar", "en"]
    }
    </script>

    <link rel="preload" href="{{ asset('fonts/thmanyah/thmanyah-sans-Regular.woff2') }}" as="font" type="font/woff2" crossorigin />
    <link rel="preload" href="{{ asset('fonts/thmanyah/thmanyah-sans-Bold.woff2') }}" as="font" type="font/woff2" crossorigin />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" media="print" onload="this.media='all'" />
    <noscript>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    </noscript>
    @include('partials.thmanyah-fonts')
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --font-sans: 'Thmanyah Sans', 'Tajawal', 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
            --font-display: 'Thmanyah Serif Display', 'Thmanyah Sans', 'Tajawal', 'Inter', serif;
            --bg: #f2efe9;
            --fg: #513f40;
            --card: #fbf9f5;
            --card-fg: #513f40;
            --primary: #9f576f;
            --primary-rgb: 159, 87, 111;
            --muted: #e9e3dc;
            --muted-fg: #806a69;
            --border: #d9cec6;
            --glass-bg: rgba(251, 249, 245, 0.78);
            --glass-border: rgba(159, 87, 111, 0.16);
        }

        [data-theme="dark"] {
            --bg: #302326;
            --fg: #f2efe9;
            --card: #3b2c2e;
            --card-fg: #f2efe9;
            --primary: #c99a94;
            --primary-rgb: 201, 154, 148;
            --muted: #463538;
            --muted-fg: #cbb6ae;
            --border: #5a4243;
            --glass-bg: rgba(59, 44, 46, 0.72);
            --glass-border: rgba(201, 154, 148, 0.18);
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: var(--font-sans);
            background-color: var(--bg);
            color: var(--fg);
            min-height: 100vh;
            overflow-x: hidden;
            line-height: 1.6;
        }

        [data-theme="dark"] body {
            background-image:
                radial-gradient(circle at top right, rgba(226, 164, 176, 0.16) 0%, transparent 60%),
                radial-gradient(circle at bottom left, rgba(158, 82, 104, 0.1) 0%, transparent 50%);
        }

        ::selection { background-color: rgba(159, 87, 111, 0.3); }
        a { text-decoration: none; color: inherit; }
        img { max-width: 100%; display: block; }

        .glass-panel {
            background: var(--glass-bg);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid var(--glass-border);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
        }

        .text-gradient-primary { background: none; -webkit-text-fill-color: currentColor; background-clip: border-box; color: var(--primary); }
        #about .section-title { color: var(--primary); }

        .container { max-width: 1280px; margin: 0 auto; padding: 0 24px; }

        /* ============ HEADER ============ */
        .header {
            position: fixed;
            top: 24px;
            left: 0;
            right: 0;
            z-index: 50;
            display: flex;
            justify-content: center;
            padding: 0 16px;
            transition: transform 0.3s ease;
        }
        .header.hidden { transform: translateY(-120px); }

        .header-inner {
            width: 100%;
            max-width: 1280px;
            border-radius: 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 24px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }

        .logo { display: flex; align-items: center; gap: 12px; cursor: pointer; }
        .logo-icon {
            width: 36px; height: 36px; border-radius: 12px;
            background: linear-gradient(135deg, #5e3048, var(--primary), #b96d88);
            padding: 1px; display: flex; align-items: center; justify-content: center;
        }
        .logo-icon-inner {
            width: 100%; height: 100%; background: var(--bg); border-radius: 11px;
            display: flex; align-items: center; justify-content: center;
        }
        .logo-icon-inner span {
            font-weight: 800; font-size: 11px; letter-spacing: -0.5px;
            background: linear-gradient(135deg, #eeb4c0, #c98a9c);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .logo-text { display: flex; flex-direction: column; }
        .logo-name { font-weight: 800; font-size: 14px; color: var(--fg); }
        .logo-sub { font-size: 9px; font-weight: 700; color: var(--muted-fg); letter-spacing: 2px; text-transform: uppercase; margin-top: 1px; }

        .nav { display: flex; flex: 1; justify-content: center; }
        .nav ul { display: flex; gap: 32px; list-style: none; }
        .nav a {
            font-size: 14px; font-weight: 500; color: var(--muted-fg);
            cursor: pointer; transition: color 0.2s; position: relative;
        }
        .nav a:hover { color: var(--fg); }
        .nav a::after {
            content: ''; position: absolute; bottom: -8px; left: 0; width: 0; height: 2px;
            background: rgba(var(--primary-rgb), 0.8); border-radius: 4px; transition: width 0.3s;
            box-shadow: 0 0 8px rgba(var(--primary-rgb), 0.8);
        }
        .nav a:hover::after { width: 100%; }

        .header-actions { display: flex; align-items: center; gap: 8px; }
        .theme-toggle {
            width: 36px; height: 36px; border-radius: 12px; border: 1px solid var(--border);
            background: var(--card); color: var(--fg); cursor: pointer;
            display: flex; align-items: center; justify-content: center; font-size: 16px; transition: all 0.2s;
        }
        .theme-toggle:hover { border-color: var(--primary); color: var(--primary); }
        .lang-btn {
            padding: 6px 14px; border-radius: 9999px; border: 1px solid var(--border);
            background: var(--card); color: var(--primary); font-size: 11px; font-weight: 700;
            font-family: monospace; transition: all 0.2s; text-decoration: none; display: inline-block;
        }
        .lang-btn:hover { border-color: var(--primary); }
        .mobile-menu-btn { display: none; background: none; border: none; color: var(--fg); cursor: pointer; padding: 8px; font-size: 24px; }
        @media (max-width: 768px) { .nav { display: none; } .mobile-menu-btn { display: flex; } }

        /* ============ HERO ============ */
        .hero {
            position: relative; min-height: 100vh; display: flex; flex-direction: column;
            padding-top: 80px; overflow: hidden; background: var(--bg);
        }
        .dot-pattern {
            position: absolute; inset: 0; opacity: 0.3;
            background-image: radial-gradient(circle, var(--muted-fg) 1px, transparent 1px);
            background-size: 24px 24px; pointer-events: none;
        }
        .hero-content {
            position: relative; z-index: 10; max-width: 1280px; margin: 0 auto; padding: 0 24px;
            flex: 1; display: flex; flex-direction: row; align-items: center; justify-content: space-between;
            gap: 80px; padding-bottom: 48px;
        }
        .hero-left { flex: 1; display: flex; flex-direction: column; align-items: stretch; text-align: start; }
        .badge-available { align-self: flex-start; }
        .hero-buttons, .social-links { justify-content: flex-start; }
        .hero-right { flex: 1; max-width: 400px; display: flex; justify-content: center; align-items: center; }
        @media (max-width: 768px) {
            .hero-content { flex-direction: column; gap: 48px; }
            .hero-left { text-align: start; }
        }

        .badge-available {
            display: inline-flex; align-items: center; gap: 10px; padding: 6px 16px;
            border-radius: 9999px; border: 1px solid rgba(var(--primary-rgb), 0.15);
            font-size: 12px; font-weight: 500; color: var(--muted-fg); margin-bottom: 24px;
        }
        .ping-dot { position: relative; width: 8px; height: 8px; }
        .ping-dot::before {
            content: ''; position: absolute; inset: 0; border-radius: 50%;
            background: #4ade80; animation: ping 1.5s cubic-bezier(0, 0, 0.2, 1) infinite;
        }
        .ping-dot span { position: relative; display: block; width: 8px; height: 8px; border-radius: 50%; background: #22c55e; }
        @keyframes ping { 75%, 100% { transform: scale(2); opacity: 0; } }

        .hero-title { font-size: clamp(3rem, 6vw, 4.5rem); font-weight: 700; letter-spacing: -0.02em; margin-bottom: 8px; line-height: 1.1; }
        .hero-name {
            font-size: clamp(3rem, 6.5vw, 5.5rem); font-weight: 900; line-height: 1;
            letter-spacing: -0.03em; padding-bottom: 8px; display: block;
        }
        .hero-name-dark {
            background: linear-gradient(135deg, #f2dbe6, #b96d88, #e7c4d6);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
            animation: aurora 6s ease-in-out infinite;
        }
        .hero-name-light {
            background: linear-gradient(135deg, #6d3453 0%, #b96d88 50%, #6d3453 100%, #b96d88 100%);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
        }
        @keyframes aurora { 0%, 100% { filter: hue-rotate(0deg); } 50% { filter: hue-rotate(30deg); } }

        .hero-desc { font-size: 18px; color: var(--muted-fg); max-width: 540px; line-height: 1.7; margin-bottom: 32px; }
        .hero-buttons { display: flex; flex-wrap: wrap; gap: 16px; margin-bottom: 40px; }
        .btn {
            display: inline-flex; align-items: center; gap: 8px; padding: 0 28px; height: 48px;
            border-radius: 9999px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.3s; border: none; outline: none;
        }
        .btn-primary { background: var(--primary); color: #fff; box-shadow: 0 0 20px rgba(var(--primary-rgb), 0.3); }
        .btn-primary:hover { box-shadow: 0 0 30px rgba(var(--primary-rgb), 0.5); transform: translateY(-2px); }
        .btn-outline { background: transparent; color: var(--fg); border: 1px solid rgba(255, 255, 255, 0.1); }
        [data-theme="light"] .btn-outline { border-color: rgba(0, 0, 0, 0.1); background: rgba(255,255,255,0.7); backdrop-filter: blur(24px); }
        .btn-outline:hover { transform: translateY(-2px); }

        .social-links { display: flex; gap: 20px; }
        .social-links a { color: var(--muted-fg); transition: all 0.2s; font-size: 20px; }
        .social-links a:hover { color: var(--fg); transform: translateY(-2px); }

        /* ============ ID CARD ============ */
        .id-card-wrapper { perspective: 800px; width: 100%; max-width: 340px; }
        .id-card {
            background: var(--card); border-radius: 20px; overflow: hidden;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3); animation: swing 4s ease-in-out infinite; transform-origin: top center;
        }
        @keyframes swing { 0%, 100% { transform: rotate(-1deg); } 50% { transform: rotate(1deg); } }

        .id-card-header {
            position: relative; padding: 28px 20px 24px; display: flex; flex-direction: column;
            align-items: center; background: linear-gradient(135deg, #2d1c31, var(--primary), #100e14); color: #fff; overflow: hidden;
        }
        .id-card-header::before {
            content: ''; position: absolute; inset: 0;
            background-image: radial-gradient(rgba(255,255,255,0.5) 1px, transparent 1px);
            background-size: 12px 12px; opacity: 0.1;
        }
        .id-card-avatar {
            margin-top: 4px; width: 112px; height: 112px; border-radius: 50%; padding: 3px;
            background: linear-gradient(135deg, #b96d88, var(--primary), #e7c4d6); position: relative;
        }
        .id-card-avatar-inner {
            width: 100%; height: 100%; border-radius: 50%;
background: linear-gradient(135deg, #713b58, #b96d88);
            display: flex; align-items: center; justify-content: center;
            font-size: 2.5rem; font-weight: 900; color: #fff;
        }
        .id-card-avatar .online-dot {
            position: absolute; bottom: 4px; right: 8px; width: 16px; height: 16px;
            border-radius: 50%; background: #10b981; border: 2px solid #fff;
        }

        .id-card-body { padding: 20px; display: flex; flex-direction: column; align-items: center; text-align: center; gap: 12px; }
        .id-card-name { font-size: 20px; font-weight: 800; color: var(--fg); letter-spacing: -0.02em; }
        .id-card-role-badge {
            display: inline-flex; align-items: center; gap: 6px; padding: 3px 12px; border-radius: 9999px;
            background: rgba(var(--primary-rgb), 0.1); border: 1px solid rgba(var(--primary-rgb), 0.3);
            color: var(--primary); font-size: 11px; font-weight: 600;
        }
        .id-card-divider { width: 100%; border-top: 1px solid var(--border); opacity: 0.6; }
        .id-card-grid {
            display: grid; grid-template-columns: 1fr 1fr; gap: 10px; width: 100%; text-align: start;
            background: var(--muted); padding: 12px; border-radius: 12px; border: 1px solid var(--border);
        }
        .id-card-grid-item span:first-child { display: block; font-size: 9px; text-transform: uppercase; letter-spacing: 2px; font-weight: 700; color: var(--muted-fg); }
        .id-card-grid-item span:last-child { font-weight: 700; font-size: 12px; color: var(--fg); }
        .id-card-grid-item.active span:last-child { color: #10b981; }
        .id-card-barcode {
            display: flex; gap: 2.5px; align-items: flex-end; height: 28px; padding: 2px 12px;
            background: rgba(255,255,255,0.9); border-radius: 8px; border: 1px solid var(--border);
            width: 100%; justify-content: center;
        }
        [data-theme="dark"] .id-card-barcode { background: rgba(0,0,0,0.4); }
        .id-card-barcode div { background: var(--fg); border-radius: 1px; }
        .id-card-footer-info { display: flex; justify-content: space-between; width: 100%; padding: 0 4px; font-size: 10px; }
        .id-card-footer-info .mono { font-family: monospace; font-weight: 700; color: var(--primary); letter-spacing: 1px; }
        .id-card-footer-info .brand { font-weight: 600; color: var(--muted-fg); text-transform: uppercase; letter-spacing: 1px; font-size: 9px; }
        @media (max-width: 768px) { .hero-right { max-width: 300px; } }

        /* ============ TECH STACK MARQUEE ============ */
        .tech-stack { width: 100%; position: relative; z-index: 10; margin-top: auto; padding: 24px 0; overflow: hidden; }
        .tech-marquee { display: flex; gap: 48px; animation: marquee 30s linear infinite; white-space: nowrap; }
        .tech-marquee:hover { animation-play-state: paused; }
        .tech-item { display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 500; color: var(--muted-fg); flex-shrink: 0; }
        .tech-item i { font-size: 20px; filter: grayscale(1) opacity(0.5); transition: all 0.3s; }
        .tech-item:hover i { filter: grayscale(0) opacity(1); }
        @keyframes marquee { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }

        /* ============ SECTION TITLES ============ */
        .section { padding: 96px 0; }
        .section-title { font-size: clamp(1.875rem, 4vw, 3rem); font-weight: 700; letter-spacing: -0.02em; margin-bottom: 16px; }
        .section-subtitle { font-size: 18px; color: var(--muted-fg); max-width: 600px; }
        .section-header { margin-bottom: 64px; }
        .section-header.text-center { text-align: center; }
        .section-header.text-center .section-subtitle { margin: 0 auto; }

        /* ============ ABOUT ============ */
        .about-grid { display: flex; gap: 64px; align-items: center; }
        .about-text { flex: 1; }
        .about-text p { font-size: 18px; color: var(--muted-fg); line-height: 1.8; margin-top: 24px; }
        .about-stats { flex: 1; display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .stat-card {
            padding: 24px; border-radius: 16px; border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative; overflow: hidden; transition: border-color 0.3s;
        }
        .stat-card:hover { border-color: rgba(var(--primary-rgb), 0.5); }
        .stat-card::before {
            content: ''; position: absolute; right: -24px; top: -24px; width: 96px; height: 96px;
            background: rgba(var(--primary-rgb), 0.1); border-radius: 50%; filter: blur(40px);
        }
        .stat-icon { width: 48px; height: 48px; border-radius: 12px; background: rgba(var(--primary-rgb), 0.1); display: flex; align-items: center; justify-content: center; color: var(--primary); margin-bottom: 16px; font-size: 24px; }
        .stat-value { font-size: 30px; font-weight: 700; color: var(--fg); margin-bottom: 4px; }
        .stat-label { font-size: 13px; font-weight: 500; color: var(--muted-fg); }
        @media (max-width: 768px) { .about-grid { flex-direction: column; gap: 48px; } }

        /* ============ SERVICES ============ */
        .services-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
        @media (max-width: 768px) { .services-grid { grid-template-columns: 1fr; } }
        .service-card {
            padding: 32px; border-radius: 2rem; border: 1px solid var(--border);
            background: rgba(var(--primary-rgb), 0.02); transition: all 0.3s; position: relative; overflow: hidden;
        }
        .service-card:hover { border-color: var(--primary); transform: translateY(-4px); }
        .service-card::before {
            content: ''; position: absolute; inset: 0;
            background: radial-gradient(600px circle at var(--mouse-x, 50%) var(--mouse-y, 50%), rgba(var(--primary-rgb), 0.06), transparent 40%);
            pointer-events: none; opacity: 0; transition: opacity 0.3s;
        }
        .service-card:hover::before { opacity: 1; }
        .service-icon { width: 56px; height: 56px; border-radius: 16px; background: rgba(var(--primary-rgb), 0.1); border: 1px solid rgba(var(--primary-rgb), 0.25); display: flex; align-items: center; justify-content: center; color: var(--primary); margin-bottom: 24px; font-size: 28px; }
        .service-title { font-size: 24px; font-weight: 700; color: var(--fg); margin-bottom: 12px; letter-spacing: -0.01em; }
        .service-desc { font-size: 15px; color: var(--muted-fg); line-height: 1.7; }

        /* ============ PROJECTS ============ */
        .projects-grid { display: grid; grid-template-columns: repeat(12, 1fr); gap: 24px; }
        .project-card {
            position: relative; border-radius: 2.25rem; overflow: hidden;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15); border: 1px solid rgba(255, 255, 255, 0.1);
            display: block; transition: transform 0.3s;
        }
        .project-card:hover { transform: translateY(-4px); }
        .project-card.col-7 { grid-column: span 7; height: 420px; }
        .project-card.col-5 { grid-column: span 5; height: 420px; }
        @media (max-width: 768px) { .project-card.col-7, .project-card.col-5 { grid-column: span 12; height: 300px; } }

        .project-bg { position: absolute; inset: 0; background: #0a0a0a; }
        .project-bg img { width: 100%; height: 100%; object-fit: cover; object-position: top center; opacity: 0.8; transition: all 0.7s; }
        .project-card:hover .project-bg img { transform: scale(1.05); opacity: 1; }
        .project-bg::after { content: ''; position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.9), rgba(0,0,0,0.4), transparent); }
        .project-placeholder { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, var(--card), var(--muted)); }
        .project-placeholder i { font-size: 4rem; color: var(--muted-fg); opacity: 0.3; }

        .project-info { position: absolute; inset: 0; padding: 32px; display: flex; flex-direction: column; justify-content: flex-end; }
        .project-info-inner { display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; transform: translateY(8px); transition: transform 0.3s; }
        .project-card:hover .project-info-inner { transform: translateY(0); }
        .project-title { font-size: clamp(1.5rem, 3vw, 1.875rem); font-weight: 800; color: #fff; letter-spacing: -0.02em; margin-bottom: 8px; }
        .project-subtitle { font-size: 14px; font-weight: 500; color: rgba(255,255,255,0.8); }
        .project-tags { display: flex; gap: 6px; flex-wrap: wrap; margin-top: 12px; }
        .project-tag { font-size: 11px; font-weight: 600; padding: 4px 10px; border-radius: 9999px; background: rgba(var(--primary-rgb), 0.2); border: 1px solid rgba(var(--primary-rgb), 0.3); color: #b96d88; }

        .project-arrow {
            width: 48px; height: 48px; border-radius: 50%; background: rgba(255,255,255,0.2);
            backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.3);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
            transform: rotate(45deg); transition: all 0.3s;
        }
        .project-card:hover .project-arrow { transform: rotate(0deg); background: #fff; color: #000; }
        .project-arrow svg { width: 24px; height: 24px; color: #fff; transition: color 0.3s; }
        .project-card:hover .project-arrow svg { color: #000; }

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

        .project-category-card { text-align: center; padding: 60px 32px; }
        .project-category-card i { font-size: 3rem; color: var(--muted-fg); opacity: 0.5; margin-bottom: 16px; }

        /* ============ CAREER TIMELINE ============ */
        .timeline { position: relative; max-width: 900px; margin: 0 auto; padding-left: 28px; }
        .timeline::before { content: ''; position: absolute; left: 5px; top: 12px; bottom: 12px; width: 1px; background: linear-gradient(var(--primary), rgba(var(--primary-rgb), 0.12)); }
        .timeline-item { position: relative; margin-bottom: 18px; padding-left: 20px; }
        .timeline-item::before { content: ''; position: absolute; left: -1px; top: 26px; width: 12px; height: 12px; border-radius: 50%; background: var(--primary); border: 3px solid var(--muted); box-shadow: 0 0 0 1px rgba(var(--primary-rgb), 0.35); z-index: 1; }
        .timeline-card { padding: 22px 24px; border: 1px solid var(--border); border-radius: 18px; background: var(--glass-bg); transition: border-color .25s, transform .25s, box-shadow .25s; }
        .timeline-card:hover { border-color: rgba(var(--primary-rgb), .5); transform: translateY(-2px); box-shadow: 0 14px 30px rgba(37, 21, 29, .08); }
        .timeline-top { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 12px; }
        .timeline-year { display: inline-flex; align-items: center; width: fit-content; font-family: monospace; font-size: 11px; font-weight: 700; color: var(--primary); padding: 5px 10px; border-radius: 999px; background: rgba(var(--primary-rgb), .1); border: 1px solid rgba(var(--primary-rgb), .22); }
        .timeline-subtitle { font-size: 12px; font-weight: 700; color: var(--muted-fg); }
        .timeline-title { font-size: 19px; font-weight: 800; color: var(--fg); margin-bottom: 12px; }
        .timeline-desc { font-size: 13px; color: var(--muted-fg); line-height: 1.75; margin-bottom: 10px; }
        .timeline-points { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px 22px; list-style: none; }
        .timeline-points li { position: relative; padding-inline-start: 17px; font-size: 12px; line-height: 1.65; color: var(--muted-fg); }
        .timeline-points li::before { content: '•'; position: absolute; inset-inline-start: 0; color: var(--primary); font-size: 18px; line-height: 1.1; }

        /* ============ EDUCATION ============ */
        .education-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 32px; }
        @media (max-width: 768px) { .education-grid { grid-template-columns: 1fr; } }
        .edu-card { padding: 32px; border-radius: 2.25rem; border: 1px solid var(--border); background: rgba(var(--primary-rgb), 0.02); box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1); }
        .edu-card-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; margin-bottom: 24px; }
        .edu-icon { width: 56px; height: 56px; border-radius: 16px; background: rgba(var(--primary-rgb), 0.1); border: 1px solid rgba(var(--primary-rgb), 0.25); display: flex; align-items: center; justify-content: center; color: var(--primary); font-size: 28px; }
        .edu-badge { padding: 6px 14px; border-radius: 9999px; font-size: 11px; font-weight: 800; display: flex; align-items: center; gap: 6px; white-space: nowrap; }
        .edu-badge.green { color: #34d399; background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3); }
        .edu-badge.purple { color: var(--primary); background: rgba(var(--primary-rgb), 0.1); border: 1px solid rgba(var(--primary-rgb), 0.3); }
        .edu-degree { font-size: 22px; font-weight: 800; color: var(--fg); letter-spacing: -0.01em; margin-bottom: 8px; }
        .edu-cert-img { width: 100%; height: 220px; object-fit: cover; border-radius: 1.4rem; border: 1px solid var(--border); margin-bottom: 1.75rem; cursor: zoom-in; display: block; }
        .edu-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 16px; font-size: 12px; font-weight: 600; color: var(--muted-fg); padding-bottom: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--border); }
        .edu-meta span { display: flex; align-items: center; gap: 6px; }
        .edu-meta .school { color: var(--fg); font-weight: 700; }
        .edu-meta .year { color: var(--primary); font-family: monospace; font-weight: 700; }
        .edu-list { list-style: none; }
        .edu-list li { display: flex; align-items: flex-start; gap: 12px; font-size: 13px; color: var(--muted-fg); margin-bottom: 14px; line-height: 1.6; }
        .edu-list li::before { content: '✓'; color: var(--primary); font-weight: 700; flex-shrink: 0; margin-top: 1px; }

        /* ============ SKILLS ============ */
        .skills-section { margin-top: 64px; }
        .skills-header { display: flex; align-items: center; gap: 10px; margin-bottom: 20px; }
        .skills-icon { width: 34px; height: 34px; border-radius: 10px; background: rgba(var(--primary-rgb), 0.1); border: 1px solid rgba(var(--primary-rgb), 0.2); display: flex; align-items: center; justify-content: center; color: var(--primary); font-size: 17px; }
        .skills-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        @media (max-width: 768px) { .skills-grid { grid-template-columns: 1fr; } }

        .skills-card { padding: 20px; border-radius: 1.25rem; border: 1px solid rgba(255, 255, 255, 0.15); box-shadow: 0 18px 35px rgba(0, 0, 0, 0.08); display: flex; flex-direction: column; }
        .skills-card-header { display: flex; align-items: center; justify-content: space-between; padding-bottom: 12px; margin-bottom: 16px; border-bottom: 1px solid var(--border); }
        .skills-card-title { font-size: 15px; font-weight: 700; color: var(--fg); display: flex; align-items: center; gap: 6px; }
        .skills-card-badge { font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: .7px; color: var(--muted-fg); padding: 3px 8px; background: var(--muted); border-radius: 9999px; border: 1px solid var(--border); }
        .skills-section-title { font-size: 24px; font-weight: 800; letter-spacing: -0.01em; }

        .skill-bar-group { margin-bottom: 0; }
        .skill-bar-header { display: flex; justify-content: space-between; align-items: center; }
        .skill-bar-name { font-size: 12px; font-weight: 600; color: var(--fg); display: flex; align-items: center; gap: 7px; white-space: nowrap; }
        .skill-bar-name .icon-box { padding: 4px; border-radius: 6px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); font-size: 12px; }
        .skill-bar-percent { font-family: monospace; font-weight: 700; font-size: 12px; color: var(--primary); padding: 2px 10px; background: rgba(var(--primary-rgb), 0.1); border-radius: 9999px; border: 1px solid rgba(var(--primary-rgb), 0.2); }
        .skill-bar-track { height: 3px; width: 100%; margin-top: 6px; background: var(--muted); border-radius: 9999px; overflow: hidden; border: 1px solid var(--border); padding: 0; }
        .skill-bar-fill { height: 100%; background: linear-gradient(90deg, #5e3048, var(--primary), #e4bed0); border-radius: 9999px; position: relative; box-shadow: 0 0 12px rgba(var(--primary-rgb), 0.5); transition: width 1.5s ease-out; }
        .skill-bar-fill::after { content: ''; position: absolute; right: 0; top: 0; bottom: 0; width: 8px; background: #fff; border-radius: 50%; box-shadow: 0 0 8px #fff; }

        .skill-bar-grid { display: flex; flex-wrap: wrap; gap: 8px; align-content: flex-start; }
        .skill-bar-tile { flex: 1 1 145px; padding: 8px 10px; border: 1px solid var(--border); border-radius: 10px; background: rgba(var(--primary-rgb), 0.03); }
        .soft-skills-grid { display: flex; flex-wrap: wrap; gap: 8px; align-content: flex-start; }
        .soft-skill-tag { flex: 1 1 calc(50% - 8px); padding: 9px 10px; border-radius: 10px; border: 1px solid; font-size: 12px; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 7px; cursor: default; transition: transform 0.2s; text-align: center; color: var(--fg); }
        .soft-skill-tag:hover { transform: scale(1.05); }
        .soft-skill-tag .icon-box { padding: 5px; border-radius: 7px; font-size: 12px; background: var(--muted); border: 1px solid var(--border); }
        .soft-skill-tag.amber { border-color: rgba(245, 158, 11, 0.45); background: rgba(245, 158, 11, 0.14); }
        .soft-skill-tag.purple { border-color: rgba(159, 87, 111, 0.4); background: rgba(159, 87, 111, 0.14); }
        .soft-skill-tag.sky { border-color: rgba(160, 123, 168, 0.4); background: rgba(160, 123, 168, 0.14); }
        .soft-skill-tag.rose { border-color: rgba(220, 100, 130, 0.4); background: rgba(220, 100, 130, 0.14); }
        .soft-skill-tag.yellow { border-color: rgba(234, 179, 8, 0.45); background: rgba(234, 179, 8, 0.14); }
        .soft-skill-tag.emerald { border-color: rgba(16, 185, 129, 0.4); background: rgba(16, 185, 129, 0.14); }

        /* ============ TESTIMONIALS ============ */
        .testimonials-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
        @media (max-width: 768px) { .testimonials-grid { grid-template-columns: 1fr; } }
        .testimonial-card { padding: 32px; border-radius: 24px; border: 1px solid rgba(255, 255, 255, 0.1); display: flex; flex-direction: column; position: relative; overflow: hidden; transition: border-color 0.5s; }
        .testimonial-card:hover { border-color: rgba(var(--primary-rgb), 0.3); }
        .testimonial-card::before { content: ''; position: absolute; right: -40px; top: -40px; width: 128px; height: 128px; background: rgba(var(--primary-rgb), 0.1); border-radius: 50%; filter: blur(60px); transition: background 0.5s; }
        .testimonial-card:hover::before { background: rgba(var(--primary-rgb), 0.2); }
        .testimonial-quote { position: absolute; top: 24px; right: 32px; color: rgba(var(--primary-rgb), 0.1); font-size: 40px; font-weight: 900; line-height: 1; user-select: none; }
        .testimonial-text { color: var(--muted-fg); line-height: 1.7; flex-grow: 1; font-style: italic; margin-bottom: 32px; position: relative; z-index: 1; font-size: 14px; }
        .testimonial-author { display: flex; align-items: center; gap: 16px; position: relative; z-index: 1; }
        .testimonial-avatar { width: 48px; height: 48px; border-radius: 50%; object-fit: cover; border: 1px solid rgba(255,255,255,0.1); background: linear-gradient(135deg, #713b58, #b96d88); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 14px; }
        .testimonial-name { font-weight: 700; font-size: 14px; color: var(--fg); }
        .testimonial-role { font-size: 12px; font-weight: 500; color: var(--primary); }

        /* ============ CONTACT ============ */
        .contact-panel { padding: 48px; border-radius: 3rem; border: 1px solid rgba(255, 255, 255, 0.1); position: relative; overflow: hidden; }
        .contact-panel::before { content: ''; position: absolute; top: -160px; right: -160px; width: 384px; height: 384px; background: rgba(var(--primary-rgb), 0.2); filter: blur(120px); border-radius: 50%; pointer-events: none; }
        .contact-panel::after { content: ''; position: absolute; bottom: -160px; left: -160px; width: 384px; height: 384px; background: rgba(159, 87, 111, 0.1); filter: blur(120px); border-radius: 50%; pointer-events: none; }
        .contact-inner { position: relative; z-index: 10; display: flex; gap: 96px; }
        @media (max-width: 768px) { .contact-inner { flex-direction: column; gap: 48px; } }
        .contact-left { flex: 1; }
        .contact-title { font-size: clamp(2.25rem, 4vw, 3rem); font-weight: 700; letter-spacing: -0.02em; margin-bottom: 16px; }
        .contact-desc { color: var(--muted-fg); line-height: 1.7; margin-bottom: 32px; }
        .contact-info { display: flex; flex-direction: column; gap: 24px; }
        .contact-info-item { display: flex; align-items: center; gap: 16px; color: var(--muted-fg); cursor: pointer; transition: color 0.2s; }
        .contact-info-item:hover { color: var(--primary); }
        .contact-info-icon { width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; transition: transform 0.2s; }
        .contact-info-item:hover .contact-info-icon { transform: scale(1.1); }
        .contact-info-text { font-weight: 500; }

        .contact-form-wrapper { flex: 1; padding: 32px; border-radius: 2rem; border: 1px solid rgba(255, 255, 255, 0.1); position: relative; }
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-size: 13px; font-weight: 500; color: var(--muted-fg); margin-bottom: 6px; }
        .form-input, .form-textarea {
            width: 100%; padding: 12px 16px; border-radius: 12px; border: 1px solid var(--border);
            background: var(--muted); color: var(--fg); font-family: inherit; font-size: 14px;
            outline: none; transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-input:focus, .form-textarea:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(var(--primary-rgb), 0.1); }
        .form-textarea { resize: vertical; min-height: 120px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        @media (max-width: 500px) { .form-row { grid-template-columns: 1fr; } }
        .btn-submit {
            width: 100%; padding: 14px; border-radius: 12px; border: none; background: var(--primary);
            color: #fff; font-family: inherit; font-size: 15px; font-weight: 600; cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 8px; transition: all 0.3s;
            box-shadow: 0 0 20px rgba(var(--primary-rgb), 0.3);
        }
        .btn-submit:hover { box-shadow: 0 0 30px rgba(var(--primary-rgb), 0.5); transform: translateY(-2px); }

        /* ============ FOOTER ============ */
        .footer { padding: 48px 0; border-top: 1px solid var(--border); }
        .footer-inner { display: flex; flex-direction: column; align-items: center; gap: 24px; }
        .footer-nav { display: flex; gap: 32px; }
        .footer-nav a { font-size: 13px; font-weight: 500; color: var(--muted-fg); transition: color 0.2s; }
        .footer-nav a:hover { color: var(--primary); }
        .footer-social { display: flex; gap: 16px; }
        .footer-social a { width: 40px; height: 40px; border-radius: 12px; border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; color: var(--muted-fg); transition: all 0.2s; font-size: 18px; }
        .footer-social a:hover { border-color: var(--primary); color: var(--primary); }
        .footer-copy { font-size: 13px; color: var(--muted-fg); }
        .footer-copy a { color: var(--primary); }

        .back-to-top {
            position: fixed; bottom: 32px; right: 32px; width: 48px; height: 48px; border-radius: 16px;
            background: var(--primary); color: #fff; display: flex; align-items: center; justify-content: center;
            cursor: pointer; opacity: 0; transform: translateY(20px); transition: all 0.3s; z-index: 90;
            border: none; font-size: 20px; box-shadow: 0 4px 20px rgba(var(--primary-rgb), 0.4);
        }
        .back-to-top.visible { opacity: 1; transform: translateY(0); }
        .back-to-top:hover { transform: translateY(-4px); }

        /* ============ ANIMATIONS ============ */
        .fade-in { opacity: 0; transform: translateY(30px); transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1); }
        .fade-in.visible { opacity: 1; transform: translateY(0); }

        /* ============ FLOATING DOCK ============ */
        .dock {
            position: fixed; bottom: 8px; left: 50%; transform: translateX(-50%); z-index: 999;
            display: flex; gap: 4px; padding: 8px 12px; border-radius: 20px;
            background: var(--glass-bg); backdrop-filter: blur(24px); border: 1px solid var(--glass-border);
            box-shadow: 0 8px 32px rgba(0,0,0,0.15); opacity: 0; transform: translateX(-50%) translateY(100px);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .dock.visible { opacity: 1; transform: translateX(-50%) translateY(0); }
        .dock-item { display: flex; flex-direction: column; align-items: center; gap: 4px; padding: 8px 12px; border-radius: 12px; cursor: pointer; transition: all 0.2s; position: relative; }
        .dock-item:hover { background: rgba(var(--primary-rgb), 0.15); }
        .dock-item:hover .dock-label { opacity: 1; transform: translateY(0); }
        .dock-item .dock-icon { width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; color: var(--fg); font-size: 18px; }
        .dock-label {
            position: absolute; top: -32px; left: 50%; transform: translateX(-50%) translateY(8px);
            background: var(--card); color: var(--fg); padding: 4px 10px; border-radius: 8px;
            font-size: 11px; font-weight: 600; white-space: nowrap; opacity: 0; transition: all 0.2s;
            pointer-events: none; box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        @media (max-width: 768px) { .dock { display: none; } }

        /* RTL adjustments */
        [dir="rtl"] .timeline { padding-left: 0; padding-right: 28px; }
        [dir="rtl"] .timeline::before { left: auto; right: 5px; }
        [dir="rtl"] .timeline-item { padding-left: 0; padding-right: 20px; }
        [dir="rtl"] .timeline-item::before { left: auto; right: -1px; }
        [dir="rtl"] .id-card-grid { text-align: right; }
        [dir="rtl"] .testimonial-quote { right: auto; left: 32px; }

        /* ============ VISUAL POLISH ============ */
        :root {
            --bg: #f2efe9;
            --fg: #513f40;
            --card: #fbf9f5;
            --muted: #e9e3dc;
            --muted-fg: #806a69;
            --primary: #9f576f;
            --primary-rgb: 159, 87, 111;
            --border: #d9cec6;
            --glass-bg: rgba(255, 255, 255, 0.82);
            --glass-border: rgba(159, 87, 111, 0.16);
        }
        [data-theme="dark"] {
            --bg: #302326;
            --fg: #f2efe9;
            --card: #3b2c2e;
            --muted: #463538;
            --muted-fg: #cbb6ae;
            --primary: #c99a94;
            --primary-rgb: 201, 154, 148;
            --border: #5a4243;
            --glass-bg: rgba(59, 44, 46, 0.72);
            --glass-border: rgba(201, 154, 148, 0.18);
        }
        body { line-height: 1.7; }
        .container { max-width: 1160px; }
        .glass-panel { box-shadow: 0 12px 36px rgba(37, 21, 29, 0.07); }
        [data-theme="dark"] .glass-panel { box-shadow: 0 16px 42px rgba(0, 0, 0, 0.2); }
        .header { top: 16px; }
        .header-inner { max-width: 1160px; border-radius: 16px; padding: 11px 18px; position: relative; }
        .nav ul { gap: 26px; }
        .nav a { font-size: 13px; }
        .hero { padding-top: 92px; }
        .hero { background: radial-gradient(circle at 78% 42%, rgba(var(--primary-rgb), .13), transparent 34%), var(--bg); }
        .hero::before { content: ''; position: absolute; width: 420px; height: 420px; top: 18%; inset-inline-end: 12%; border: 1px solid rgba(var(--primary-rgb), .1); border-radius: 50%; box-shadow: 0 0 0 28px rgba(var(--primary-rgb), .025), 0 0 0 56px rgba(var(--primary-rgb), .018); pointer-events: none; }
        .dot-pattern { opacity: .12; background-size: 32px 32px; }
        .hero-content { max-width: 1160px; min-height: calc(100vh - 100px); gap: 72px; padding-top: 42px; }
        .hero-left { max-width: 650px; }
        .badge-available { padding: 7px 13px; margin-bottom: 22px; background: rgba(var(--primary-rgb), .06); backdrop-filter: blur(12px); }
        .hero-title { font-size: clamp(1.2rem, 2.1vw, 1.7rem); font-weight: 500; color: var(--muted-fg); margin-bottom: 8px; letter-spacing: 0; }
        .hero-name { font-size: clamp(3.4rem, 7vw, 6.2rem); letter-spacing: -.065em; line-height: .98; }
        .hero-desc { font-size: 17px; max-width: 560px; line-height: 1.9; margin-top: 24px; }
        .hero-buttons { gap: 10px; margin-top: 4px; margin-bottom: 28px; }
        .btn { height: 46px; padding: 0 21px; border-radius: 12px; }
        .btn-primary { box-shadow: 0 12px 28px rgba(var(--primary-rgb), .25); }
        .btn-outline { border-color: var(--border); background: rgba(var(--primary-rgb), .03); }
        .social-links { gap: 14px; padding-top: 18px; border-top: 1px solid var(--border); width: fit-content; }
        .social-links a { width: 34px; height: 34px; display: flex; align-items: center; justify-content: center; border: 1px solid var(--border); border-radius: 10px; font-size: 15px; }
        .hero-right { max-width: 390px; }
        .id-card { border: 0; border-radius: 20px; animation: swing 4s ease-in-out infinite; }
        .id-card-header { padding: 28px 20px 24px; }
        .id-card-avatar { width: 112px; height: 112px; }
        .id-card-body { padding: 20px; gap: 12px; }
        .hero-art { position: relative; width: min(100%, 410px); aspect-ratio: 1 / 1.08; overflow: hidden; border: 1px solid rgba(var(--primary-rgb), .28); border-radius: 28px; background: linear-gradient(145deg, rgba(var(--primary-rgb), .16), rgba(18, 13, 18, .2) 56%, rgba(var(--primary-rgb), .06)); box-shadow: 0 30px 70px rgba(26, 13, 21, .2); animation: hero-art-float 9s ease-in-out infinite; }
        .hero-art::before { content: ''; position: absolute; inset: 14px; border: 1px solid rgba(var(--primary-rgb), .18); border-radius: 20px; pointer-events: none; }
        .hero-art::after { content: ''; position: absolute; inset: 0; background: linear-gradient(120deg, transparent 35%, rgba(255,255,255,.08) 50%, transparent 65%); transform: translateX(-100%); animation: hero-art-shine 7s ease-in-out 2s infinite; pointer-events: none; }
        .hero-art-topline, .hero-art-footer { position: absolute; inset-inline: 24px; display: flex; justify-content: space-between; color: var(--muted-fg); font: 700 10px/1 monospace; letter-spacing: .14em; }
        .hero-art-topline { top: 24px; }
        .hero-art-footer { bottom: 24px; color: rgba(var(--primary-rgb), .9); }
        .hero-art-monogram { position: absolute; top: 28%; inset-inline-start: 11%; color: var(--fg); font-size: clamp(7rem, 16vw, 10rem); font-weight: 900; letter-spacing: -.13em; line-height: .8; text-shadow: 16px 18px 0 rgba(var(--primary-rgb), .16); }
        .hero-art-monogram span { color: var(--primary); }
        .hero-art-caption { position: absolute; bottom: 26%; inset-inline-end: 11%; display: grid; gap: 4px; text-align: end; color: var(--muted-fg); font: 700 10px/1.2 monospace; letter-spacing: .16em; }
        .hero-art-stamp { position: absolute; top: 34%; inset-inline-end: 12%; display: flex; align-items: center; gap: 7px; color: var(--primary); font: 700 9px/1.25 monospace; text-transform: uppercase; letter-spacing: .08em; }
        .hero-art-stamp i { font-size: 16px; }
        .hero-art-orbit { position: absolute; border: 1px solid rgba(var(--primary-rgb), .25); border-radius: 50%; transform: rotate(-28deg); pointer-events: none; }
        .orbit-one { width: 118%; height: 38%; top: 34%; inset-inline-start: -10%; }
        .orbit-two { width: 82%; height: 76%; top: 13%; inset-inline-start: 7%; transform: rotate(38deg); border-color: rgba(var(--primary-rgb), .12); }
        .hero-art-glow { position: absolute; width: 180px; height: 180px; top: 22%; inset-inline-start: 28%; border-radius: 50%; background: rgba(var(--primary-rgb), .25); filter: blur(52px); }
        .hero-brand-art { background: #171319; border-color: rgba(255,255,255,.16); color: #fff; }
        .brand-art-grid { position: absolute; inset: 0; opacity: .16; background-image: linear-gradient(rgba(255,255,255,.12) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.12) 1px, transparent 1px); background-size: 42px 42px; mask-image: linear-gradient(to bottom, black, transparent 75%); }
        .brand-art-topline, .brand-art-footer { position: absolute; inset-inline: 28px; z-index: 2; display: flex; justify-content: space-between; font: 700 9px/1 monospace; letter-spacing: .16em; color: rgba(255,255,255,.56); }
        .brand-art-topline { top: 28px; }
        .brand-art-footer { bottom: 28px; color: rgba(255,255,255,.72); }
        .brand-art-ring { position: absolute; z-index: 1; border: 1px solid rgba(212,162,189,.42); border-radius: 50%; transform: rotate(-24deg); }
        .brand-art-ring.ring-one { width: 86%; height: 35%; top: 32%; inset-inline-start: 7%; animation: brand-ring-drift 8s ease-in-out infinite; }
        .brand-art-ring.ring-two { width: 68%; height: 76%; top: 12%; inset-inline-start: 16%; border-color: rgba(212,162,189,.18); transform: rotate(34deg); }
        .brand-art-logo { position: absolute; z-index: 2; width: 45%; height: auto; top: 22%; inset-inline-start: 27.5%; filter: drop-shadow(0 12px 22px rgba(212,162,189,.22)); animation: brand-logo-breathe 6s ease-in-out infinite; }
        .brand-art-title { position: absolute; z-index: 3; bottom: 16%; inset-inline-start: 10%; color: #fff; font-size: clamp(1.8rem, 4vw, 2.7rem); font-weight: 800; letter-spacing: -.04em; line-height: .9; }
        .brand-art-title span { color: #b96d88; font-size: .56em; letter-spacing: .12em; }
        @keyframes brand-ring-drift { 0%, 100% { transform: rotate(-24deg) translateY(0); } 50% { transform: rotate(-20deg) translateY(-5px); } }
        @keyframes brand-logo-breathe { 0%, 100% { transform: translateY(0) scale(1); } 50% { transform: translateY(-5px) scale(1.025); } }
        @keyframes hero-art-float { 0%, 100% { transform: translateY(0) rotate(-.5deg); } 50% { transform: translateY(-8px) rotate(.5deg); } }
        @keyframes hero-art-shine { 0%, 55%, 100% { transform: translateX(-100%); } 70% { transform: translateX(100%); } }
        .section { padding: 76px 0; }
        .section-header { margin-bottom: 42px; }
        .section-title { font-size: clamp(1.75rem, 3.4vw, 2.6rem); }
        .about-grid { gap: 48px; }
        .about-text p { font-size: 16px; line-height: 1.9; }
        .stat-card, .service-card, .edu-card, .testimonial-card { border-radius: 20px; }
        .stat-card { padding: 20px; }
        .service-card { padding: 26px; }
        .service-icon { width: 48px; height: 48px; border-radius: 13px; font-size: 22px; margin-bottom: 18px; }
        .service-title { font-size: 20px; }
        .projects-grid { gap: 18px; }
        .project-card { border-radius: 20px; }
        .project-info { padding: 24px; }
        .contact-panel { padding: 36px; border-radius: 24px; }
        .contact-form-wrapper { border-radius: 18px; }
        .btn, .btn-submit { min-height: 44px; }
        .skills-grid { grid-template-columns: 1.15fr .85fr; gap: 18px; align-items: stretch; }
        .skills-card { padding: 24px; border-radius: 22px; }
        .skills-card-title { color: var(--fg); }
        .skills-card-title i { color: var(--primary); font-size: 14px; }
        .skill-bar-grid, .soft-skills-grid { display: flex; flex-wrap: wrap; gap: 10px; align-content: flex-start; }
        .skill-bar-tile, .soft-skill-tag {
            flex: 0 1 auto; min-width: 0; min-height: 0; padding: 9px 13px;
            border: 1px solid var(--border); border-radius: 999px;
            background: rgba(var(--primary-rgb), .045); color: var(--fg);
            transition: border-color .2s, background .2s, transform .2s;
        }
        .skill-bar-tile:hover, .soft-skill-tag:hover {
            border-color: rgba(var(--primary-rgb), .6); background: rgba(var(--primary-rgb), .11); transform: translateY(-2px);
        }
        .skill-bar-header { margin: 0; }
        .skill-bar-name { font-size: 12px; gap: 7px; }
        .skill-bar-name .icon-box, .soft-skill-tag .icon-box { padding: 0; border: 0; background: transparent; font-size: 12px; color: var(--primary); }
        .skill-bar-track { display: none; }
        .soft-skill-tag { justify-content: flex-start; font-size: 12px; }
        .soft-skill-tag.amber, .soft-skill-tag.purple, .soft-skill-tag.sky,
        .soft-skill-tag.rose, .soft-skill-tag.yellow, .soft-skill-tag.emerald {
            border-color: var(--border); background: rgba(var(--primary-rgb), .045);
        }
        :is(a, button, input, textarea, select):focus-visible { outline: 3px solid rgba(var(--primary-rgb), 0.55); outline-offset: 3px; }
        @media (max-width: 768px) {
            .header { top: 10px; padding: 0 10px; }
            .header-inner { padding: 9px 12px; }
            .nav.mobile-open {
                display: block; position: absolute; top: calc(100% + 8px); inset-inline: 0;
                padding: 10px; border: 1px solid var(--glass-border); border-radius: 16px;
                background: var(--glass-bg); backdrop-filter: blur(24px); box-shadow: 0 16px 30px rgba(0,0,0,.16);
            }
            .nav.mobile-open ul { display: grid; gap: 2px; }
            .nav.mobile-open a { display: block; padding: 11px 12px; border-radius: 10px; }
            .nav.mobile-open a:hover { background: rgba(var(--primary-rgb), .1); }
            .nav.mobile-open a::after { display: none; }
            .hero { min-height: auto; padding-top: 126px; }
            .hero::before { width: 280px; height: 280px; top: 22%; inset-inline-end: 4%; }
            .hero-content { min-height: auto; gap: 38px; padding-top: 20px; padding-bottom: 32px; }
            .hero-name { font-size: clamp(3rem, 15vw, 4.8rem); }
            .hero-desc { font-size: 15px; margin-top: 20px; }
            .hero-right { max-width: 310px; }
            .hero-art { border-radius: 22px; }
            .section { padding: 60px 0; }
            .section-header { margin-bottom: 30px; }
            .contact-panel { padding: 24px; }
            .skills-grid { grid-template-columns: 1fr; }
            .timeline { padding-left: 20px; }
            .timeline-item { padding-left: 16px; }
            .timeline-points { grid-template-columns: 1fr; }
            [dir="rtl"] .timeline { padding-left: 0; padding-right: 20px; }
            [dir="rtl"] .timeline-item { padding-left: 0; padding-right: 16px; }
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
            .fade-in { opacity: 1; transform: none; }
        }

        /* ============ HERO FINAL ART DIRECTION ============ */
        .hero {
            min-height: 92vh;
            padding-top: 104px;
            background: var(--bg);
        }
        .hero::before { display: none; }
        .hero-content {
            min-height: calc(92vh - 104px);
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(300px, .85fr);
            align-items: center;
            gap: clamp(40px, 8vw, 120px);
            padding-top: 24px;
        }
        .hero-left { max-width: 700px; }
        .badge-available {
            margin-bottom: 28px;
            border: 0;
            border-inline-start: 3px solid var(--primary);
            border-radius: 0;
            padding: 3px 0 3px 12px;
            background: transparent;
            letter-spacing: .01em;
        }
        [dir="rtl"] .badge-available { padding: 3px 12px 3px 0; }
        .hero-title {
            margin-bottom: 12px;
            font-size: clamp(1.15rem, 2vw, 1.45rem);
            font-weight: 500;
            color: var(--muted-fg);
        }
        .hero-name {
            display: block;
            font-size: clamp(4.2rem, 9vw, 8.6rem);
            line-height: .86;
            letter-spacing: -.09em;
            white-space: nowrap;
        }
        .hero-desc { max-width: 530px; margin-top: 30px; font-size: 16px; line-height: 1.9; }
        .hero-buttons { margin-top: 30px; margin-bottom: 22px; }
        .social-links { margin-top: 0; }
        .hero-right { width: 100%; max-width: none; justify-content: flex-end; }
        .hero-brand-art {
            width: min(100%, 420px);
            margin-inline-start: auto;
            aspect-ratio: 4 / 5;
            border-radius: 0;
            border: 0;
            border-inline-start: 1px solid rgba(var(--primary-rgb), .5);
            border-bottom: 1px solid rgba(var(--primary-rgb), .5);
            box-shadow: none;
            background: linear-gradient(145deg, #1c171d 0%, #100e12 72%);
        }
        .hero-brand-art::before { inset: 18px; border-radius: 0; border-color: rgba(255,255,255,.12); }
        .hero-brand-art::after { display: none; }
        .brand-art-topline, .brand-art-footer { inset-inline: 30px; }
        .brand-art-topline { top: 30px; }
        .brand-art-footer { bottom: 30px; }
        .brand-art-logo { width: 48%; top: 20%; inset-inline-start: 26%; }
        .brand-art-title { bottom: 14%; inset-inline-start: 12%; font-size: clamp(2rem, 4vw, 3rem); }
        .brand-art-ring.ring-one { width: 92%; inset-inline-start: 4%; opacity: .65; }
        .brand-art-ring.ring-two { opacity: .45; }
        @media (max-width: 768px) {
            .hero { min-height: auto; padding-top: 128px; }
            .hero-content { min-height: auto; grid-template-columns: 1fr; gap: 46px; padding-top: 18px; }
            .hero-left { max-width: none; }
            .hero-name { font-size: clamp(3.6rem, 18vw, 6.2rem); white-space: normal; }
            .hero-right { justify-content: center; }
            .hero-brand-art { width: min(100%, 330px); margin: 0 auto; }
        }

        /* ============ PREMIUM PASS ============ */
        :root {
            --bg: #f2efe9;
            --fg: #513f40;
            --card: #fbf9f5;
            --muted: #e9e3dc;
            --muted-fg: #806a69;
            --primary: #9f576f;
            --primary-rgb: 159, 87, 111;
            --border: #d9cec6;
            --glass-bg: rgba(255, 255, 255, 0.86);
            --glass-border: rgba(159, 87, 111, 0.14);
            --shadow-sm: 0 1px 2px rgba(37, 31, 41, 0.05);
            --shadow-md: 0 22px 48px -30px rgba(37, 31, 41, 0.35);
            --ease: cubic-bezier(0.22, 0.61, 0.36, 1);
        }
        [data-theme="dark"] {
            --bg: #302326;
            --fg: #f2efe9;
            --card: #3b2c2e;
            --muted: #463538;
            --muted-fg: #cbb6ae;
            --primary: #c99a94;
            --primary-rgb: 201, 154, 148;
            --border: #5a4243;
            --glass-bg: rgba(59, 44, 46, 0.72);
            --glass-border: rgba(201, 154, 148, 0.18);
            --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.35);
            --shadow-md: 0 26px 56px -32px rgba(0, 0, 0, 0.9);
        }

        html { scroll-padding-top: 112px; }
        body { background-color: var(--bg); font-feature-settings: "kern" 1; }
        [data-theme="dark"] body {
            background-image:
                radial-gradient(880px 520px at 82% -10%, rgba(var(--primary-rgb), 0.13), transparent 62%),
                radial-gradient(700px 460px at -5% 100%, rgba(var(--primary-rgb), 0.07), transparent 60%);
            background-attachment: fixed;
        }
        ::-webkit-scrollbar { width: 10px; height: 10px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(var(--primary-rgb), 0.3); border-radius: 999px; border: 3px solid var(--bg); }
        ::-webkit-scrollbar-thumb:hover { background: rgba(var(--primary-rgb), 0.5); }

        /* --- header --- */
        .header { background: transparent; border: 0; box-shadow: none; backdrop-filter: none; -webkit-backdrop-filter: none; }
        .header-inner {
            border-radius: 14px; padding: 10px 16px 10px 20px;
            background: var(--glass-bg); border: 1px solid var(--border);
            box-shadow: var(--shadow-sm); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px);
        }
        .nav ul { gap: 24px; }
        .nav a { font-size: 13px; font-weight: 500; letter-spacing: 0.01em; }
        .nav a.active { color: var(--fg); }
        .nav a.active::after { width: 100%; }
        .theme-toggle { width: 34px; height: 34px; border-radius: 10px; font-size: 13px; }
        .lang-btn { display: inline-flex; align-items: center; height: 34px; padding: 0 12px; border-radius: 10px; font-family: inherit; font-size: 10.5px; letter-spacing: 0.08em; }

        /* --- hero --- */
        .hero {
            min-height: 88vh; padding-top: 108px;
            background: radial-gradient(720px 420px at 78% 28%, rgba(var(--primary-rgb), 0.09), transparent 66%), var(--bg);
        }
        .hero-content { min-height: calc(88vh - 108px); gap: clamp(36px, 6vw, 96px); }
        .badge-available { border-inline-start-width: 2px; padding-block: 2px; font-size: 12px; letter-spacing: 0.02em; }
        .hero-title { font-size: clamp(1.05rem, 1.8vw, 1.3rem); font-weight: 500; letter-spacing: 0; color: var(--muted-fg); }
        .hero-name { font-size: clamp(2.6rem, 4.7vw, 4.2rem); line-height: 1.05; letter-spacing: -0.055em; }
        [dir="rtl"] .hero-name { letter-spacing: 0; font-weight: 800; }
        .hero-name-dark { animation: none; background: linear-gradient(135deg, #f2dbe6 0%, #b96d88 58%, #e7c4d6 100%); -webkit-background-clip: text; background-clip: text; }
        .hero-name-light { background: linear-gradient(135deg, #6d3453 0%, #b96d88 55%, #82456a 100%); -webkit-background-clip: text; background-clip: text; }
        .hero-desc { max-width: 500px; font-size: 16px; line-height: 1.95; color: var(--muted-fg); }
        .hero-buttons { gap: 12px; margin-top: 28px; }
        .social-links { gap: 10px; padding-top: 22px; }
        .social-links a {
            width: 36px; height: 36px; border-radius: 9px; border: 1px solid var(--border);
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 14px; color: var(--muted-fg); transition: all 0.25s var(--ease);
        }
        .social-links a:hover { color: var(--primary); border-color: rgba(var(--primary-rgb), 0.45); background: rgba(var(--primary-rgb), 0.06); transform: translateY(-2px); }
        .hero-right { position: relative; isolation: isolate; }
        .hero-right::before {
            content: ''; position: absolute; inset: -12%; border-radius: 50%; z-index: 0; pointer-events: none;
            background: radial-gradient(closest-side, rgba(var(--primary-rgb), 0.16), transparent 72%);
        }
        .id-card-wrapper { position: relative; z-index: 1; max-width: 348px; }
        .tech-marquee { gap: 42px; }
        .tech-item { font-size: 12.5px; letter-spacing: 0.02em; }
        .tech-item i { font-size: 17px; }

        /* --- identity card --- */
        .id-card {
            border: 1px solid var(--border); border-radius: 14px; box-shadow: var(--shadow-md);
            animation: none; transition: transform 0.4s var(--ease), box-shadow 0.4s var(--ease);
        }
        .id-card:hover { transform: translateY(-4px); }
        .id-card-header {
            padding: 32px 22px 26px;
            background: linear-gradient(180deg, rgba(var(--primary-rgb), 0.1), transparent);
            border-bottom: 1px solid var(--border);
        }
        .id-card-header::before { display: none; }
        .id-card-avatar { width: 104px; height: 104px; padding: 1px; background: linear-gradient(150deg, var(--primary), rgba(var(--primary-rgb), 0.12)); }
        .id-card-avatar-inner { background: var(--card); color: var(--primary); font-size: 2rem; font-weight: 800; letter-spacing: 0.06em; }
        .id-card-avatar .online-dot { width: 13px; height: 13px; bottom: 3px; right: 3px; border: 2px solid var(--card); }
        .id-card-body { padding: 22px; gap: 14px; }
        .id-card-name { font-size: 19px; font-weight: 800; letter-spacing: 0; }
        .id-card-role-badge { padding: 5px 12px; background: transparent; border: 1px solid var(--border); color: var(--muted-fg); font-size: 9.5px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; }
        .id-card-divider { display: none; }
        .id-card-grid { padding: 0; gap: 0; background: transparent; border-radius: 12px; overflow: hidden; }
        .id-card-grid-item { padding: 13px 15px; }
        .id-card-grid-item:nth-child(odd) { border-inline-end: 1px solid var(--border); }
        .id-card-grid-item:nth-child(-n + 2) { border-bottom: 1px solid var(--border); }
        .id-card-grid-item span:first-child { font-size: 8.5px; letter-spacing: 0.16em; }
        [dir="rtl"] .id-card-grid-item span:first-child { font-size: 9px; letter-spacing: 0; }
        .id-card-grid-item span:last-child { font-size: 12.5px; }
        .id-card-barcode { height: 22px; margin-top: 2px; background: transparent; border: 0; opacity: 0.35; }
        [data-theme="dark"] .id-card-barcode { background: transparent; }
        .id-card-footer-info { font-size: 9px; opacity: 0.8; }
        .id-card-footer-info .mono { letter-spacing: 0.16em; }

        /* --- editorial portrait (shown when a hero photo exists) --- */
        .hero-portrait {
            position: relative; z-index: 1; flex: 0 0 auto;
            width: min(100%, 404px); aspect-ratio: 4 / 5; overflow: hidden;
            border: 1px solid var(--border); border-radius: 16px;
            background: var(--muted); box-shadow: 0 24px 48px -28px rgba(38, 20, 28, 0.42);
        }
        .hero-portrait img { width: 100%; height: 100%; object-fit: cover; object-position: center 18%; display: block; }
        .hero-portrait::before {
            content: ''; position: absolute; inset: 12px; z-index: 2; pointer-events: none;
            border: 1px solid rgba(255, 255, 255, 0.24); border-radius: 9px;
        }
        .hero-portrait::after {
            content: ''; position: absolute; inset: 0; z-index: 1;
            background: linear-gradient(to top, rgba(12, 9, 13, 0.78) 0%, rgba(12, 9, 13, 0.18) 34%, transparent 58%);
        }
        .hero-portrait-caption {
            position: absolute; inset-inline: 26px; bottom: 24px; z-index: 3;
            display: flex; align-items: flex-end; justify-content: space-between; gap: 14px; color: #fff;
        }
        .hero-portrait-meta { display: flex; flex-direction: column; gap: 5px; min-width: 0; }
        .hero-portrait-role { font-size: 9.5px; font-weight: 700; letter-spacing: 0.18em; text-transform: uppercase; color: rgba(255, 255, 255, 0.7); }
        .hero-portrait-name { font-size: 19px; font-weight: 800; letter-spacing: 0; color: #fff; }
        .hero-portrait-status {
            display: inline-flex; align-items: center; gap: 7px; flex-shrink: 0; white-space: nowrap;
            padding: 6px 11px; border-radius: 999px; font-size: 10px; font-weight: 600;
            color: #fff; background: rgba(255, 255, 255, 0.14); border: 1px solid rgba(255, 255, 255, 0.22);
            backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
        }
        .hero-portrait-status .ping-dot { width: 6px; height: 6px; }
        .hero-portrait-status .ping-dot span { width: 6px; height: 6px; }

        /* --- section rhythm --- */
        .section { padding: 104px 0; }
        .section--tint { background: rgba(var(--primary-rgb), 0.026); border-block: 1px solid var(--border); }
        .section-header { margin-bottom: 54px; }
        .section-title { font-size: clamp(1.7rem, 3.2vw, 2.45rem); font-weight: 800; letter-spacing: -0.035em; }
        [dir="rtl"] .section-title { letter-spacing: 0; }
        .section-subtitle { max-width: 540px; font-size: 15.5px; line-height: 1.85; }
        .section-title::before, .contact-title::before {
            content: ''; display: block; margin-bottom: 16px;
            font-size: 10px; font-weight: 700; letter-spacing: 0.26em; text-transform: uppercase;
            color: var(--primary); -webkit-text-fill-color: var(--primary); background: none; opacity: 0.95;
        }
        [dir="rtl"] .section-title::before, [dir="rtl"] .contact-title::before { letter-spacing: 0; font-size: 11px; }
        .section-header.text-center .section-title::before { text-align: center; }
        #about .section-title::before { content: "01 — Profile"; }
        #services .section-title::before { content: "02 — Services"; }
        #projects .section-title::before { content: "03 — Selected Work"; }
        #career .section-title::before { content: "04 — Experience"; }
        #education .section-title::before { content: "05 — Education"; }
        #certificates .section-title::before { content: "06 — Certificates"; }
        #testimonials .section-title::before { content: "07 — Testimonials"; }
        #contact .contact-title::before { content: "08 — Contact"; }
        [dir="rtl"] #about .section-title::before { content: "٠١ — نبذة"; }
        [dir="rtl"] #services .section-title::before { content: "٠٢ — الخدمات"; }
        [dir="rtl"] #projects .section-title::before { content: "٠٣ — أعمال مختارة"; }
        [dir="rtl"] #career .section-title::before { content: "٠٤ — الخبرة"; }
        [dir="rtl"] #education .section-title::before { content: "٠٥ — التعليم"; }
        [dir="rtl"] #certificates .section-title::before { content: "٠٦ — الشهادات"; }
        [dir="rtl"] #testimonials .section-title::before { content: "٠٧ — آراء العملاء"; }
        [dir="rtl"] #contact .contact-title::before { content: "٠٨ — تواصل"; }

        /* --- buttons --- */
        .btn { height: 46px; border-radius: 10px; font-weight: 600; letter-spacing: 0.01em; }
        .btn-primary {
            background-color: var(--primary);
            background-image: linear-gradient(180deg, rgba(255, 255, 255, 0.16), rgba(255, 255, 255, 0));
            color: #fff; box-shadow: 0 14px 28px -16px rgba(var(--primary-rgb), 0.95);
        }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 18px 32px -16px rgba(var(--primary-rgb), 1); }
        .btn-outline { border: 1px solid var(--border); background: transparent; }
        .btn-outline:hover { border-color: rgba(var(--primary-rgb), 0.5); background: rgba(var(--primary-rgb), 0.06); }

        /* --- cards --- */
        .stat-card, .service-card, .testimonial-card, .edu-card, .skills-card, .contact-form-wrapper { border: 1px solid var(--border); border-radius: 16px; }
        .about-stats { gap: 14px; }
        .stat-card { padding: 22px; }
        .stat-icon { width: 42px; height: 42px; border-radius: 11px; font-size: 18px; margin-bottom: 18px; background: rgba(var(--primary-rgb), 0.08); }
        .stat-value { font-size: 27px; font-weight: 800; letter-spacing: -0.02em; font-variant-numeric: tabular-nums; }
        .stat-label { font-size: 12px; }
        .service-card { padding: 30px; background: var(--card); box-shadow: var(--shadow-sm); }
        .service-card:hover { transform: translateY(-3px); border-color: rgba(var(--primary-rgb), 0.4); box-shadow: var(--shadow-md); }
        .service-icon { width: 46px; height: 46px; border-radius: 12px; font-size: 20px; margin-bottom: 20px; background: rgba(var(--primary-rgb), 0.08); border-color: rgba(var(--primary-rgb), 0.16); }
        .service-title { font-size: 19px; letter-spacing: 0; }
        .service-desc { font-size: 14px; line-height: 1.8; }
        .services-grid .service-card:first-child { grid-column: 1 / -1; }
        .services-grid .service-card:first-child .service-desc { max-width: 640px; }

        /* --- projects --- */
        .project-filters { display: flex; gap: 10px; margin-bottom: 38px; justify-content: center; flex-wrap: wrap; }
        .filter-btn {
            display: inline-flex; align-items: center; gap: 8px; padding: 9px 20px; border-radius: 999px;
            border: 1px solid var(--border); background: transparent; color: var(--muted-fg);
            font-family: inherit; font-size: 12.5px; font-weight: 600; cursor: pointer; transition: all 0.25s var(--ease);
        }
        .filter-btn:hover { border-color: rgba(var(--primary-rgb), 0.45); color: var(--fg); }
        .filter-btn.active { background: var(--primary); border-color: var(--primary); color: #fff; }
        .project-card { border-radius: 16px; border: 1px solid var(--border); box-shadow: var(--shadow-md); }
        .project-info { padding: 26px; }
        .project-title { letter-spacing: 0; }
        .project-tag { background: rgba(255, 255, 255, 0.13); border-color: rgba(255, 255, 255, 0.22); color: #fff; backdrop-filter: blur(8px); }
        .project-card.no-image .project-tag { background: rgba(var(--primary-rgb), 0.1); border-color: rgba(var(--primary-rgb), 0.28); color: var(--primary); }

        /* --- معرض المشاريع: نسخة فاخرة --- */
        .projects-grid { gap: 22px; }
        .project-card {
            border-radius: 22px;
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
            color: rgba(255, 255, 255, .78);
            text-shadow: 0 1px 14px rgba(0, 0, 0, .55);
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
        .project-card.no-image .project-index { color: var(--muted-fg); }
        .project-card.no-image .project-kind {
            background: rgba(var(--primary-rgb), .1); border-color: rgba(var(--primary-rgb), .28); color: var(--primary);
        }

        .project-title { font-size: clamp(1.35rem, 2.2vw, 2rem); line-height: 1.15; }
        .project-card.feature .project-title { font-size: clamp(1.75rem, 3.2vw, 2.6rem); }
        .project-subtitle { max-width: 58ch; line-height: 1.6; }
        .project-info-inner { transform: none; }

        .project-actions { display: flex; align-items: center; gap: 14px; flex-shrink: 0; }
        .project-cta {
            font-size: 12px; font-weight: 700; letter-spacing: .02em; color: #fff;
            opacity: 0; transform: translateX(8px); transition: opacity .35s var(--ease), transform .35s var(--ease);
            white-space: nowrap;
        }
        .project-card:hover .project-cta { opacity: 1; transform: none; }
        .project-arrow { width: 52px; height: 52px; }
        .project-card:hover .project-arrow { background: var(--primary); border-color: var(--primary); }
        .project-card:hover .project-arrow svg { color: #fff; }
        .project-card.no-image .project-cta { color: var(--primary); }
        .project-card.feature .project-info { padding: 40px; }
        @media (max-width: 640px) { .project-card.feature .project-info { padding: 24px; } }

        /* --- timeline / education / skills --- */
        .timeline-card { padding: 24px 26px; border-radius: 14px; background: var(--card); }
        .timeline-title { font-size: 18px; letter-spacing: 0; }
        .education-grid { grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 22px; }
        .edu-card { padding: 28px; box-shadow: var(--shadow-sm); }
        .edu-degree { font-size: 20px; letter-spacing: 0; }
        .edu-icon { width: 46px; height: 46px; border-radius: 12px; font-size: 20px; background: rgba(var(--primary-rgb), 0.08); }
        .edu-badge { font-size: 10.5px; letter-spacing: 0.02em; }
        .skills-section { margin-top: 72px; }
        .skills-card { padding: 26px; background: var(--card); box-shadow: var(--shadow-sm); }

        /* --- testimonials --- */
        .testimonials-grid { grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
        .testimonial-card { padding: 30px; }
        .testimonial-text { font-style: normal; font-size: 14.5px; line-height: 1.85; }

        /* --- contact / footer --- */
        .contact-panel { padding: 44px; border-radius: 20px; background: var(--card); box-shadow: var(--shadow-md); }
        .contact-title { font-size: clamp(1.8rem, 3vw, 2.4rem); font-weight: 800; letter-spacing: 0; }
        .contact-desc { font-size: 15px; }
        .contact-form-wrapper { padding: 28px; background: var(--muted); box-shadow: none; }
        .form-input, .form-textarea { background: var(--card); border-radius: 10px; font-size: 14px; }
        .form-label { font-size: 12px; letter-spacing: 0.02em; }
        .btn-submit { border-radius: 10px; }
        .footer { padding: 44px 0 40px; border-top: 1px solid var(--border); }
        .footer-nav a { font-size: 12.5px; }

        /* --- scroll progress --- */
        .scroll-progress { position: fixed; top: 0; left: 0; right: 0; height: 2px; z-index: 2000; pointer-events: none; }
        .scroll-progress span {
            display: block; height: 100%; width: 100%;
            background: linear-gradient(90deg, rgba(var(--primary-rgb), 0.25), var(--primary));
            transform: scaleX(0); transform-origin: 0 50%; transition: transform 0.1s linear;
        }
        [dir="rtl"] .scroll-progress span { transform-origin: 100% 50%; }

        @media (max-width: 768px) {
            .section { padding: 64px 0; }
            .section-header { margin-bottom: 36px; }
            .hero { min-height: auto; padding-top: 122px; }
            .hero-content { min-height: auto; }
            .hero-name { font-size: clamp(2.5rem, 12vw, 3.6rem); line-height: 1.12; white-space: normal; }
            .hero-desc { font-size: 15px; line-height: 1.85; }
            .header-inner { padding: 8px 10px 8px 14px; border-radius: 12px; }
            .id-card-wrapper { max-width: 320px; }
            .hero-portrait { width: min(100%, 320px); }
            .hero-portrait-name { font-size: 17px; }
            .hero-portrait-caption { inset-inline: 20px; bottom: 20px; }
            .section-title::before, .contact-title::before { margin-bottom: 12px; font-size: 9.5px; }
            .contact-panel { padding: 26px; }
            .testimonial-card { padding: 24px; }
            .project-info { padding: 20px; }
        }

        /* ============ شعار الموقع ============ */
        .logo-icon { width: 40px; height: 40px; padding: 0; background: none; border-radius: 0; overflow: visible; }
        .logo-icon img { width: 100%; height: 100%; object-fit: contain; }
        .logo-icon .mark-light { display: none; }
        [data-theme="light"] .logo-icon .mark-dark { display: none; }
        [data-theme="light"] .logo-icon .mark-light { display: block; }

        /* الهيرو بدون صورة شخصية: عمود واحد متوازن */
        .hero-content.hero-solo {
            grid-template-columns: minmax(0, 1fr);
            max-width: 760px;
            margin-inline: auto;
        }

        /* ============ خط ثمانية: التطبيق على الموقع ============ */
        body, button, input, textarea, select { font-family: var(--font-sans); }
        .hero-name, .section-title, .contact-title, .modal-title, .hero-portrait-name {
            font-family: var(--font-display);
        }
        [dir="rtl"] .hero-name,
        [dir="rtl"] .section-title,
        [dir="rtl"] .contact-title,
        [dir="rtl"] .modal-title,
        [dir="rtl"] .hero-portrait-name { letter-spacing: 0; }

        /* إتاحة أفضل: إبراز واضح لعناصر التركيز */
        :focus-visible { outline: 2px solid var(--primary); outline-offset: 3px; border-radius: 6px; }

        /* احترام تفضيل تقليل الحركة */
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

    <div class="scroll-progress" aria-hidden="true"><span id="scrollProgressBar"></span></div>

    <!-- HEADER -->
    <header class="header glass-panel" id="header">
        <div class="header-inner">
            <a href="#hero" class="logo">
                <span class="logo-icon">
                    <img src="{{ asset('brand/hadeel-dove.svg') }}" alt="شعار {{ __('هديل عبد') }}" width="45" height="54" />
                </span>
                <div class="logo-text">
                    <span class="logo-name">{{ __('logo_name') }}</span>
                    <span class="logo-sub">Portfolio</span>
                </div>
            </a>
            <nav class="nav">
                <ul>
                    <li><a href="#hero">{{ __('home') }}</a></li>
                    <li><a href="#about">{{ __('about') }}</a></li>
                    <li><a href="#services">{{ __('services') }}</a></li>
                    @if($sectionVisible['projects'] ?? true)
                        <li><a href="#projects">{{ __('projects') }}</a></li>
                    @endif
                    @if($sectionVisible['skills'] ?? true)
                        <li><a href="#skills">{{ __('skills') }}</a></li>
                    @endif
                    <li><a href="#contact">{{ __('contact') }}</a></li>
                </ul>
            </nav>
            <div class="header-actions">
                <button class="theme-toggle" onclick="toggleTheme()" aria-label="Toggle theme"><i class="fas fa-sun"></i></button>
                @if(app()->getLocale() == 'ar')
                    <a href="{{ url('/en') }}" class="lang-btn">EN</a>
                @else
                    <a href="{{ url('/') }}" class="lang-btn">AR</a>
                @endif
                <button class="mobile-menu-btn" aria-label="Toggle navigation" onclick="document.querySelector('.nav').classList.toggle('mobile-open')">☰</button>
            </div>
        </div>
    </header>

    <!-- HERO -->
    <section class="hero" id="hero">
        <div class="dot-pattern"></div>
            @php
                $heroPhoto = null;
                foreach (['hero.jpg', 'hero.jpeg', 'hero.png', 'hero.webp', 'profile.jpg', 'profile.png'] as $heroCandidate) {
                    if (\Illuminate\Support\Facades\Storage::disk('public')->exists($heroCandidate) || is_file(public_path('uploads/' . $heroCandidate))) {
                        $heroPhoto = asset('uploads/' . $heroCandidate);
                        break;
                    }
                }
            @endphp
        <div class="hero-content {{ $heroPhoto ? '' : 'hero-solo' }}">
            <div class="hero-left">
                <h1 class="hero-title fade-in">{{ __('hi_im') }}</h1>
                <div class="fade-in">
                    <span class="hero-name hero-name-dark" id="heroName">{{ __('هديل عبد') }}</span>
                </div>
                <p class="hero-desc fade-in">
                    {{ __('hero_desc') }}
                </p>
                <div class="hero-buttons fade-in">
                    @if($sectionVisible['projects'] ?? true)
                    <a href="#projects" class="btn btn-primary">{{ __('view_work') }}</a>
                    @endif
                    <a href="#contact" class="btn btn-outline">{{ __('contact_me') }}</a>
                    @if(\App\Models\Setting::bool('show_cv_button', false))
                    <a href="{{ route('cv.download') }}" class="btn btn-outline"><i class="fas fa-file-arrow-down"></i> {{ __('download_cv') }}</a>
                    @endif
                </div>
                <div class="social-links fade-in">
                    <a href="https://www.linkedin.com/in/hadeel-abo-safiya-a54082288" target="_blank" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://github.com/HadeelAbed" target="_blank" title="GitHub"><i class="fab fa-github"></i></a>
                    <a href="mailto:hadeeliug@gmail.com" title="Email"><i class="fas fa-envelope"></i></a>
                    <a href="https://wa.me/972594875014" target="_blank" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            @if($heroPhoto)
            <div class="hero-right fade-in">
                <figure class="hero-portrait">
                    <img src="{{ $heroPhoto }}" alt="{{ __('هديل عبد') }} — {{ __('specialty_val') }}" loading="eager" fetchpriority="high" decoding="async" />
                    <figcaption class="hero-portrait-caption">
                        <div class="hero-portrait-meta">
                            <span class="hero-portrait-role">Full Stack Developer</span>
                            <h2 class="hero-portrait-name">{{ __('هديل عبد') }}</h2>
                        </div>
                        <span class="hero-portrait-status"><span class="ping-dot"><span></span></span> {{ __('available_for_work') }}</span>
                    </figcaption>
                </figure>
            </div>
            @endif
        </div>
        <div class="tech-stack">
            <div class="tech-marquee" id="techMarquee">
                @foreach($skills->where('is_soft', false) as $skill)
                    <div class="tech-item"><i class="{{ $skill->icon }}"></i> {{ $skill->name }}</div>
                @endforeach
                @foreach($skills->where('is_soft', false) as $skill)
                    <div class="tech-item"><i class="{{ $skill->icon }}"></i> {{ $skill->name }}</div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section class="section" id="about">
        <div class="container">
            <div class="about-grid fade-in">
                <div class="about-text">
                    <h2 class="section-title">{{ __('about_title_1') }}<span class="text-gradient-primary">{{ __('about_title_2') }}</span></h2>
                    <p>{{ __('about_text_1') }}</p>
                    <p>{{ __('about_text_2') }}</p>
                </div>
                <div class="about-stats">
                    <div class="stat-card glass-panel fade-in">
                        <div class="stat-icon"><i class="fas fa-laptop-code"></i></div>
                        <div class="stat-value">{{ $stats['projects'] }}+</div>
                        <div class="stat-label">{{ __('projects_done') }}</div>
                    </div>
                    <div class="stat-card glass-panel fade-in">
                        <div class="stat-icon"><i class="fas fa-calendar-alt"></i></div>
                        <div class="stat-value">{{ $stats['years'] }}+</div>
                        <div class="stat-label">{{ __('years_experience') }}</div>
                    </div>
                    <div class="stat-card glass-panel fade-in">
                        <div class="stat-icon"><i class="fas fa-heart"></i></div>
                        <div class="stat-value">{{ $stats['commitment'] }}%</div>
                        <div class="stat-label">{{ __('passion') }}</div>
                    </div>
                    <div class="stat-card glass-panel fade-in">
                        <div class="stat-icon"><i class="fas fa-users"></i></div>
                        <div class="stat-value">{{ $stats['skills'] }}+</div>
                        <div class="stat-label">{{ __('tech_skills') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICES -->
    <section class="section" id="services">
        <div class="container">
            <div class="section-header text-center fade-in">
                <h2 class="section-title text-gradient-primary">{{ __('services_label') }}</h2>
                <p class="section-subtitle">{{ __('services_subtitle') }}</p>
            </div>
            <div class="services-grid">
                <div class="service-card fade-in">
                    <div class="service-icon"><i class="fas fa-code"></i></div>
                    <h3 class="service-title">{{ __('fullstack_dev') }}</h3>
                    <p class="service-desc">{{ __('fullstack_desc') }}</p>
                </div>
                <div class="service-card fade-in">
                    <div class="service-icon"><i class="fas fa-palette"></i></div>
                    <h3 class="service-title">{{ __('uiux_design') }}</h3>
                    <p class="service-desc">{{ __('uiux_desc') }}</p>
                </div>
                <div class="service-card fade-in">
                    <div class="service-icon"><i class="fas fa-paint-brush"></i></div>
                    <h3 class="service-title">{{ __('graphic_design') }}</h3>
                    <p class="service-desc">{{ __('graphic_desc') }}</p>
                </div>
                <div class="service-card fade-in">
                    <div class="service-icon"><i class="fas fa-database"></i></div>
                    <h3 class="service-title">{{ __('db_arch') }}</h3>
                    <p class="service-desc">{{ __('db_desc') }}</p>
                </div>
                <div class="service-card fade-in">
                    <div class="service-icon"><i class="fas fa-plug"></i></div>
                    <h3 class="service-title">{{ __('api_dev') }}</h3>
                    <p class="service-desc">{{ __('api_desc') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- PROJECTS -->
    @if(($sectionVisible['projects'] ?? true) && $projects->isNotEmpty())
    <section class="section" id="projects">
        <div class="container">
            <div class="section-header fade-in">
                <h2 class="section-title">{{ __('projects_label') }}</h2>
                <p class="section-subtitle">{{ __('projects_subtitle') }}</p>
            </div>
            @if($designVisible && $programmingVisible)
            <div class="project-filters fade-in">
                <button class="filter-btn active" data-category="programming" onclick="filterProjects('programming', this)">
                    <i class="fas fa-laptop-code"></i> {{ __('programming_projects') }}
                </button>
                <button class="filter-btn" data-category="design" onclick="filterProjects('design', this)">
                    <i class="fas fa-palette"></i> {{ __('design_projects') }}
                </button>
            </div>
            @endif
            @php $projectLayoutIndexes = ['programming' => 0, 'design' => 0]; @endphp
            <div class="projects-grid" id="projectsGrid">
                @forelse($projects as $index => $project)
                    @php
                        $layoutIndex = $projectLayoutIndexes[$project->category] ?? $index;
                        if (array_key_exists($project->category, $projectLayoutIndexes)) {
                            $projectLayoutIndexes[$project->category]++;
                        }
                        $gallery = collect();
                        if ($project->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($project->image)) {
                            $gallery->push(\App\Support\Media::url($project->image));
                        }
                        foreach (($project->images ?? []) as $gImg) {
                            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($gImg)) {
                                $gallery->push(\App\Support\Media::url($gImg));
                            }
                        }
                        $isPrimary = $layoutIndex === 0;
                    @endphp
                    <div class="project-card col-6 fade-in project-item" @if($isPrimary) data-primary="1" @endif @if($gallery->isEmpty())no-image @endif" data-category="{{ $project->category }}" onclick="openModal(this)" data-title-ar="{{ $project->title_ar }}" data-title-en="{{ $project->title_en }}" data-desc-ar="{{ $project->description_ar }}" data-desc-en="{{ $project->description_en }}" data-tags-ar="{{ $project->tags_ar }}" data-tags-en="{{ $project->tags_en }}" data-gallery='{{ $gallery->isNotEmpty() ? json_encode($gallery->values()->all()) : '[]' }}' data-link="{{ $project->link }}" data-github="{{ $project->github_link }}" data-pdf="{{ $project->pdf ? asset('uploads/' . $project->pdf) : '' }}">
                        <span class="project-index">{{ str_pad($layoutIndex + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="project-kind"><i class="fas fa-{{ $project->category == 'programming' ? 'code' : 'palette' }}"></i>{{ $project->category == 'programming' ? __('programming_projects') : __('design_projects') }}</span>
                        @if($project->pdf)
                            <div class="project-pdf-badge"><i class="fas fa-file-pdf"></i> PDF</div>
                        @endif
                        @if($gallery->isNotEmpty())
                            <div class="project-bg"><img src="{{ $gallery->first() }}" alt="{{ $project->title }}" loading="{{ $isPrimary ? 'eager' : 'lazy' }}" decoding="async" /></div>
                        @else
                            <div class="project-placeholder"><i class="fas fa-{{ $project->category == 'programming' ? 'code' : 'palette' }}"></i></div>
                        @endif
                        <div class="project-info">
                            <div class="project-info-inner">
                                <div>
                                    <h3 class="project-title">{{ $project->title }}</h3>
                                    <p class="project-subtitle">{{ \Illuminate\Support\Str::limit($project->description, 130) }}</p>
                                    @php $tags = app()->getLocale() == 'ar' ? $project->tags_ar : $project->tags_en; @endphp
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
                    <div class="fade-in" style="grid-column:span 12;text-align:center;padding:60px;color:var(--muted-fg);">
                        <i class="fas fa-folder-open" style="font-size:3rem;display:block;margin-bottom:16px;opacity:0.3;"></i>
                        <p>{{ __('no_projects') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
    @endif

    <!-- CAREER -->
    @if($sectionVisible['careers'] ?? true)
    <section class="section section--tint" id="career">
        <div class="container">
            <div class="section-header fade-in">
                <h2 class="section-title">{{ __('career_label') }}</h2>
                <p class="section-subtitle">{{ __('career_subtitle') }}</p>
            </div>
            <div class="timeline">
                @forelse($careers as $career)
                    <div class="timeline-item fade-in">
                        @php
                            $careerParts = collect(preg_split('/\s*[•]\s*|\r?\n+/', trim($career->description)))
                                ->map(fn ($part) => trim($part))
                                ->filter()
                                ->values();
                            $careerIntro = $careerParts->first();
                            $careerPoints = $careerParts->slice(1)->take(4);
                        @endphp
                        <article class="timeline-card">
                            <div class="timeline-top">
                                <span class="timeline-year">{{ $career->date }}</span>
                                <span class="timeline-subtitle">{{ $career->company }}</span>
                            </div>
                            <h3 class="timeline-title">{{ $career->role }}</h3>
                            @if($careerIntro)
                                <p class="timeline-desc">{{ $careerIntro }}</p>
                            @endif
                            @if($careerPoints->isNotEmpty())
                                <ul class="timeline-points">
                                    @foreach($careerPoints as $point)
                                        <li>{{ $point }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </article>
                    </div>
                @empty
                    <div class="fade-in" style="text-align:center;padding:40px;color:var(--muted-fg);">
                        <p>{{ app()->getLocale() == 'ar' ? 'لا توجد بيانات بعد' : 'No data yet' }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
    @endif

    <!-- EDUCATION -->
    @if(($sectionVisible['educations'] ?? true) || ($sectionVisible['skills'] ?? true))
    <section class="section" id="education">
        <div class="container">
            @if($sectionVisible['educations'] ?? true)
            <div class="section-header fade-in">
                <h2 class="section-title">{{ __('education_label') }}</h2>
                <p class="section-subtitle">{{ __('education_subtitle') }}</p>
            </div>
            <div class="education-grid">
                @forelse($educations as $education)
                    <div class="edu-card fade-in">
                        <div class="edu-card-header">
                            <div class="edu-icon"><i class="fas fa-graduation-cap"></i></div>
                            @if($education->badge)
                                <span class="edu-badge {{ $education->badge_color }}"><i class="fas fa-medal"></i> {{ $education->badge }}</span>
                            @endif
                        </div>
                        <h3 class="edu-degree">{{ $education->title }}</h3>
                        <div class="edu-meta">
                            <span class="school"><i class="fas fa-building-columns"></i> {{ $education->school }}</span>
                            <span>•</span>
                            <span class="year"><i class="fas fa-calendar-days"></i> {{ $education->year }}</span>
                        </div>
                    </div>
                @empty
                    <div class="fade-in" style="grid-column:span 2;text-align:center;padding:40px;color:var(--muted-fg);">
                        <p>{{ app()->getLocale() == 'ar' ? 'لا توجد بيانات بعد' : 'No data yet' }}</p>
                    </div>
                @endforelse
            </div>
            @endif

            <!-- SKILLS -->
            @if($sectionVisible['skills'] ?? true)
            <div class="skills-section" id="skills">
                <div class="skills-header fade-in">
                    <div class="skills-icon"><i class="fas fa-code"></i></div>
                    <h3 class="skills-section-title">{{ __('skills_label_section') }}</h3>
                </div>
                <div class="skills-grid">
                    <div class="skills-card glass-panel fade-in">
                        <div class="skills-card-header">
                            <h4 class="skills-card-title"><i class="fas fa-laptop-code"></i> {{ __('technical_arsenal') }}</h4>
                        </div>
                        <div class="skill-bar-grid">
                        @foreach($skills->where('is_soft', false) as $skill)
                            <div class="skill-bar-group skill-bar-tile">
                                <div class="skill-bar-header">
                                    <span class="skill-bar-name"><span class="icon-box"><i class="{{ $skill->icon }}"></i></span> {{ $skill->name }}</span>
                                </div>
                                <div class="skill-bar-track"><div class="skill-bar-fill" style="width: {{ $skill->percentage }}%"></div></div>
                            </div>
                        @endforeach
                        </div>
                    </div>
                    <div class="skills-card glass-panel fade-in">
                        <div class="skills-card-header">
                            <h4 class="skills-card-title"><i class="fas fa-brain"></i> {{ __('professional_traits') }}</h4>
                        </div>
                        <div class="soft-skills-grid">
                            @php $colors = ['amber', 'purple', 'sky', 'rose', 'yellow', 'emerald']; @endphp
                            @foreach($skills->where('is_soft', true) as $index => $skill)
                                <div class="soft-skill-tag {{ $colors[$index % count($colors)] }}"><span class="icon-box"><i class="{{ $skill->icon }}"></i></span> {{ $skill->name }}</div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </section>
    @endif

    <!-- CERTIFICATES -->
    @if($sectionVisible['certificates'] ?? true)
    <section class="section" id="certificates">
        <div class="container">
            <div class="section-header fade-in">
                <h2 class="section-title">{{ __('certificates') }}</h2>
                <p class="section-subtitle">{{ __('certificates_subtitle') }}</p>
            </div>
            <div class="education-grid">
                @forelse($certificates as $certificate)
                    <div class="edu-card fade-in">
                        @if($certificate->image)
                            <img src="{{ \App\Support\Media::url($certificate->image) }}" alt="{{ $certificate->title }}" class="edu-cert-img" loading="lazy" decoding="async" onclick="currentGallery=[this.src];openLightbox(0)" onerror="this.remove()">
                        @endif
                        <div class="edu-card-header">
                            <div class="edu-icon"><i class="fas fa-award"></i></div>
                        </div>
                        <h3 class="edu-degree">{{ $certificate->title }}</h3>
                        @if($certificate->date)
                            <div class="edu-meta">
                                <span class="year"><i class="fas fa-calendar-days"></i> {{ $certificate->date }}</span>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="fade-in" style="grid-column:span 2;text-align:center;padding:40px;color:var(--muted-fg);">
                        <p>{{ app()->getLocale() == 'ar' ? 'لا توجد شهادات بعد' : 'No certificates yet' }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
    @endif

    <!-- TESTIMONIALS -->
    @if($sectionVisible['testimonials'] ?? true)
    <section class="section section--tint" id="testimonials">
        <div class="container">
            <div class="section-header text-center fade-in">
                <h2 class="section-title">{{ __('testimonials_label') }}</h2>
                <p class="section-subtitle">{{ __('testimonials_subtitle') }}</p>
            </div>
            <div class="testimonials-grid">
                @forelse($testimonials as $testimonial)
                    <div class="testimonial-card glass-panel fade-in">
                        <div class="testimonial-quote">"</div>
                        <p class="testimonial-text">{{ $testimonial->text }}</p>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar">{{ substr($testimonial->name, 0, 2) }}</div>
                            <div>
                                <h4 class="testimonial-name">{{ $testimonial->name }}</h4>
                                <p class="testimonial-role">{{ $testimonial->role }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="fade-in" style="grid-column:span 3;text-align:center;padding:40px;color:var(--muted-fg);">
                        <p>{{ app()->getLocale() == 'ar' ? 'لا توجد شهادات بعد' : 'No testimonials yet' }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
    @endif

    <!-- CONTACT -->
    <section class="section" id="contact">
        <div class="container">
            <div class="contact-panel glass-panel fade-in">
                <div class="contact-inner">
                    <div class="contact-left">
                        <h2 class="contact-title">{{ __('contact_title') }}</h2>
                        <p class="contact-desc">{{ __('contact_subtitle') }}</p>
                        <div class="contact-info">
                            <a href="mailto:hadeeliug@gmail.com" class="contact-info-item">
                                <div class="contact-info-icon glass-panel"><i class="fas fa-envelope"></i></div>
                                <span class="contact-info-text">hadeeliug@gmail.com</span>
                            </a>
                            <a href="https://www.linkedin.com/in/hadeel-abo-safiya-a54082288" target="_blank" class="contact-info-item">
                                <div class="contact-info-icon glass-panel"><i class="fab fa-linkedin"></i></div>
                                <span class="contact-info-text">LinkedIn</span>
                            </a>
                            <a href="https://github.com/HadeelAbed" target="_blank" class="contact-info-item">
                                <div class="contact-info-icon glass-panel"><i class="fab fa-github"></i></div>
                                <span class="contact-info-text">GitHub</span>
                            </a>
                            <a href="https://wa.me/972594875014" target="_blank" class="contact-info-item">
                                <div class="contact-info-icon glass-panel"><i class="fab fa-whatsapp"></i></div>
                                <span class="contact-info-text">WhatsApp</span>
                            </a>
                        </div>
                    </div>
                    <div class="contact-form-wrapper glass-panel">
                        <div id="contact-alert"></div>
                        @if(session('success'))
                            <div style="padding:12px 20px;border-radius:12px;background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.3);color:#10b981;margin-bottom:20px;font-size:14px;font-weight:600;">
                                {{ session('success') }}
                            </div>
                        @endif
                        <form method="POST" action="{{ route('contact.store') }}" id="contact-form">
                            @csrf
                            <div style="position:absolute;left:-9999px;top:-9999px;width:1px;height:1px;overflow:hidden;opacity:0;" aria-hidden="true">
                                <label for="website">Website</label>
                                <input type="text" name="website" id="website" tabindex="-1" autocomplete="off" />
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">{{ __('form_name') }}</label>
                                    <input type="text" name="name" class="form-input" placeholder="{{ __('form_name_placeholder') }}" value="{{ old('name') }}" required />
                                    @error('name')
                                        <span style="color:#ef4444;font-size:12px;">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label class="form-label">{{ __('form_email') }}</label>
                                    <input type="email" name="email" class="form-input" placeholder="{{ __('form_email_placeholder') }}" value="{{ old('email') }}" required />
                                    @error('email')
                                        <span style="color:#ef4444;font-size:12px;">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">{{ __('form_subject') }}</label>
                                <input type="text" name="subject" class="form-input" placeholder="{{ __('form_subject_placeholder') }}" value="{{ old('subject') }}" />
                            </div>
                            <div class="form-group">
                                <label class="form-label">{{ __('form_message') }}</label>
                                <textarea name="message" class="form-textarea" placeholder="{{ __('form_message_placeholder') }}" required>{{ old('message') }}</textarea>
                                @error('message')
                                    <span style="color:#ef4444;font-size:12px;">{{ $message }}</span>
                                @enderror
                            </div>
                            <button type="submit" class="btn-submit">{{ __('form_submit') }}</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="footer-inner">
                <div class="logo" style="cursor: default;">
                    <span class="logo-icon">
                        <img src="{{ asset('brand/hadeel-dove.svg') }}" alt="شعار {{ __('هديل عبد') }}" width="45" height="54" loading="lazy" />
                    </span>
                    <span class="logo-name" style="font-size: 16px;">{{ __('logo_name') }}</span>
                </div>
                <nav class="footer-nav">
                            <a href="#about">{{ __('about') }}</a>
                            @if($sectionVisible['projects'] ?? true)
                                <a href="#projects">{{ __('projects') }}</a>
                            @endif
                            @if(($sectionVisible['educations'] ?? true) || ($sectionVisible['skills'] ?? true))
                                <a href="#education">{{ __('education_label') }}</a>
                            @endif
                            <a href="#contact">{{ __('contact') }}</a>
                </nav>
                <div class="footer-social">
                    <a href="https://www.linkedin.com/in/hadeel-abo-safiya-a54082288" target="_blank" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://github.com/HadeelAbed" target="_blank" title="GitHub"><i class="fab fa-github"></i></a>
                    <a href="mailto:hadeeliug@gmail.com" title="Email"><i class="fas fa-envelope"></i></a>
                    <a href="https://wa.me/972594875014" target="_blank" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                </div>
                <p class="footer-copy">© {{ date('Y') }} <a href="#">{{ __('هديل عبد') }}</a>. {{ __('rights_reserved') }}.</p>
            </div>
        </div>
    </footer>

    <!-- BACK TO TOP -->
    <button class="back-to-top" id="backToTop" aria-label="Back to top" onclick="window.scrollTo({top:0,behavior:'smooth'})">↑</button>

    <!-- FLOATING DOCK -->
    <div class="dock glass-panel" id="dock">
        <div class="dock-item" onclick="scrollTo('hero')"><span class="dock-label">Home</span><span class="dock-icon"><i class="fas fa-home"></i></span></div>
        <div class="dock-item" onclick="scrollTo('about')"><span class="dock-label">About</span><span class="dock-icon"><i class="fas fa-user"></i></span></div>
        <div class="dock-item" onclick="scrollTo('services')"><span class="dock-label">Services</span><span class="dock-icon"><i class="fas fa-briefcase"></i></span></div>
        <div class="dock-item" onclick="scrollTo('projects')"><span class="dock-label">Projects</span><span class="dock-icon"><i class="fas fa-folder"></i></span></div>
        <div class="dock-item" onclick="scrollTo('skills')"><span class="dock-label">Skills</span><span class="dock-icon"><i class="fas fa-code"></i></span></div>
        <div class="dock-item" onclick="scrollTo('contact')"><span class="dock-label">Contact</span><span class="dock-icon"><i class="fas fa-envelope"></i></span></div>
    </div>

    <!-- PROJECT MODAL -->
    <div class="modal-overlay" id="projectModal" style="position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.6);backdrop-filter:blur(12px);display:none;align-items:center;justify-content:center;padding:24px;">
        <div style="background:var(--card);border:1px solid var(--border);border-radius:2rem;max-width:640px;width:100%;max-height:85vh;overflow-y:auto;position:relative;transform:translateY(20px) scale(0.95);transition:all 0.4s cubic-bezier(0.16,1,0.3,1);" id="modalCard">
            <button onclick="closeModal()" style="position:absolute;top:16px;right:16px;z-index:10;width:40px;height:40px;border-radius:12px;border:1px solid var(--border);background:var(--card);color:var(--muted-fg);display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:16px;transition:all 0.2s;box-shadow:0 4px 20px rgba(0,0,0,0.3);"><i class="fas fa-times"></i></button>
            <div style="padding:56px 32px 0;">
                <div id="modalTags" style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px;"></div>
                <h2 id="modalTitle" style="font-size:1.5rem;font-weight:800;margin-bottom:12px;letter-spacing:-0.02em;"></h2>
                <p id="modalDesc" style="color:var(--muted-fg);font-size:15px;line-height:1.7;margin-bottom:24px;white-space:pre-line;text-align:start;"></p>
                <div id="modalActions" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:8px;"></div>
                <div id="modalEmbed" style="display:none;margin:16px 0 8px;"></div>
            </div>
            <div id="modalThumbsWrap" style="display:none;padding:16px 32px 32px;">
                <div id="modalThumbsLabel" style="font-size:12px;font-weight:600;color:var(--muted-fg);margin-bottom:10px;"></div>
                <div id="modalThumbs" style="display:flex;gap:8px;flex-wrap:wrap;"></div>
            </div>
        </div>
    </div>

    <!-- LIGHTBOX -->
    <div id="lightbox" style="position:fixed;inset:0;z-index:10000;background:rgba(0,0,0,0.94);display:none;align-items:center;justify-content:center;">
        <button onclick="closeLightbox()" style="position:absolute;top:20px;right:20px;width:44px;height:44px;border-radius:50%;background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.25);color:#fff;font-size:18px;cursor:pointer;z-index:2;"><i class="fas fa-times"></i></button>
        <button onclick="lbStep(-1)" style="position:absolute;top:50%;left:20px;transform:translateY(-50%);width:48px;height:48px;border-radius:50%;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.25);color:#fff;font-size:18px;cursor:pointer;z-index:2;"><i class="fas fa-chevron-left"></i></button>
        <img id="lightboxImg" src="" alt="Full image" style="max-width:92vw;max-height:92vh;object-fit:contain;border-radius:12px;box-shadow:0 40px 100px rgba(0,0,0,0.6);">
        <button onclick="lbStep(1)" style="position:absolute;top:50%;right:20px;transform:translateY(-50%);width:48px;height:48px;border-radius:50%;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.25);color:#fff;font-size:18px;cursor:pointer;z-index:2;"><i class="fas fa-chevron-right"></i></button>
        <div id="lbCounter" style="position:absolute;bottom:24px;left:50%;transform:translateX(-50%);color:rgba(255,255,255,0.7);font-size:14px;font-family:ui-monospace,monospace;letter-spacing:0.05em;"></div>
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

    <style>
        .modal-thumb { width:86px; height:60px; object-fit:cover; border-radius:10px; cursor:pointer; border:2px solid var(--border); opacity:0.7; transition:all 0.2s; }
        .modal-thumb:hover { opacity:1; border-color:var(--primary); }
    </style>

    <script>
        const isAr = {{ app()->getLocale() == 'ar' ? 'true' : 'false' }};

        function isBehanceUrl(u) {
            if (!u) return false;
            try { const url = new URL(u); return /(^|\.)behance\.net$/i.test(url.hostname) && url.pathname.indexOf('/gallery/') !== -1; } catch(e) { return false; }
        }

        // Theme Toggle
        function toggleTheme() {
            const html = document.documentElement;
            const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', next);
            localStorage.setItem('portfolio-theme-v3', next);
            document.querySelector('.theme-toggle').innerHTML = next === 'dark' ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
            updateHeroName();
        }

        (function initThemeUI() {
            const dark = document.documentElement.getAttribute('data-theme') === 'dark';
            document.querySelector('.theme-toggle').innerHTML = dark ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
            updateHeroName();
        })();

        function updateHeroName() {
            const name = document.getElementById('heroName');
            if (document.documentElement.getAttribute('data-theme') === 'dark') {
                name.className = 'hero-name hero-name-dark';
            } else {
                name.className = 'hero-name hero-name-light';
            }
        }

        // Scroll to section
        function scrollTo(id) {
            document.getElementById(id)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            document.querySelector('.nav')?.classList.remove('mobile-open');
        }

        document.querySelectorAll('.nav a').forEach(link => {
            link.addEventListener('click', () => document.querySelector('.nav')?.classList.remove('mobile-open'));
        });

        const barcode = document.getElementById('barcode');
        if (barcode) {
            for (let i = 0; i < 36; i++) {
                const bar = document.createElement('div');
                const width = i % 4 === 0 ? 3.5 : i % 2 === 0 ? 2 : 1;
                const height = 50 + Math.sin(i * 1.4) * 45;
                bar.style.cssText = `width:${width}px;height:${height}%;background:var(--fg);border-radius:1px;`;
                barcode.appendChild(bar);
            }
        }

        // Fade-in on scroll
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.15 });
        document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));

        // Active nav link while scrolling
        const navLinks = Array.from(document.querySelectorAll('.nav a[href^="#"]'));
        const spy = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                navLinks.forEach(l => l.classList.toggle('active', l.getAttribute('href') === '#' + entry.target.id));
            });
        }, { rootMargin: '-45% 0px -50% 0px', threshold: 0 });
        document.querySelectorAll('section[id]').forEach(s => spy.observe(s));

        // Header hide/show
        let lastScroll = 0;
        const header = document.getElementById('header');
        const dock = document.getElementById('dock');
        const backToTop = document.getElementById('backToTop');

        window.addEventListener('scroll', () => {
            const cur = window.scrollY;
            const delta = cur - lastScroll;
            if (delta > 8 && cur > 120 && !document.querySelector('.nav')?.classList.contains('mobile-open')) {
                header.classList.add('hidden');
            } else if (delta < -8 || cur < 40) {
                header.classList.remove('hidden');
            }
            lastScroll = cur;

            const progressBar = document.getElementById('scrollProgressBar');
            if (progressBar) {
                const max = document.documentElement.scrollHeight - window.innerHeight;
                progressBar.style.transform = 'scaleX(' + (max > 0 ? Math.min(cur / max, 1) : 0) + ')';
            }

            if (cur > window.innerHeight * 0.5) {
                dock.classList.add('visible');
            } else {
                dock.classList.remove('visible');
            }

            if (cur > 400) {
                backToTop.classList.add('visible');
            } else {
                backToTop.classList.remove('visible');
            }
        }, { passive: true });

        // Service card mouse glow
        document.querySelectorAll('.service-card').forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                card.style.setProperty('--mouse-x', (e.clientX - rect.left) + 'px');
                card.style.setProperty('--mouse-y', (e.clientY - rect.top) + 'px');
            });
        });

        // Project Filters
        function filterProjects(category, btn) {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.toggle('active', b === btn));

            document.querySelectorAll('.project-item').forEach(card => {
                if (card.dataset.category === category) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
            promoteWideCovers();
        }

        // First card of each category becomes a full-width feature only when its cover is wide enough
        // (no upscaling, so it never looks blurry).
        function promoteWideCovers() {
            document.querySelectorAll('.project-item[data-primary="1"] img').forEach(function(img) {
                var card = img.closest('.project-item');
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

        // Default: show only active filter's category (or all if none active)
        document.addEventListener('DOMContentLoaded', function() {
            promoteWideCovers();
            var active = document.querySelector('.filter-btn.active');
            if (!active) return;
            var cat = active.dataset.category;
            document.querySelectorAll('.project-item').forEach(function(card) {
                card.style.display = card.dataset.category === cat ? '' : 'none';
            });
        });

        // Modal
        let currentGallery = [];
        function openModal(el) {
            document.getElementById('modalTitle').textContent = isAr ? el.dataset.titleAr : el.dataset.titleEn;
            document.getElementById('modalDesc').textContent = isAr ? el.dataset.descAr : el.dataset.descEn;
            const tags = isAr ? (el.dataset.tagsAr || '') : (el.dataset.tagsEn || '');
            document.getElementById('modalTags').innerHTML = tags ? tags.split(',').map(t => '<span style="font-size:11px;font-weight:600;padding:4px 12px;border-radius:9999px;background:rgba(var(--primary-rgb),0.1);border:1px solid rgba(var(--primary-rgb),0.3);color:var(--primary);">' + t.trim() + '</span>').join('') : '';

            try { currentGallery = JSON.parse(el.dataset.gallery || '[]') || []; } catch(e) { currentGallery = []; }
            currentPdf = el.dataset.pdf || '';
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
            if (el.dataset.link) a += '<a href="' + el.dataset.link + '" target="_blank" class="btn btn-primary"><i class="fas fa-arrow-up-right-from-square"></i> ' + (isAr ? 'عرض المشروع' : 'View Project') + '</a>';
            if (el.dataset.github) a += '<a href="' + el.dataset.github + '" target="_blank" class="btn btn-outline"><i class="fab fa-github"></i> ' + (isAr ? 'الكود' : 'Code') + '</a>';
            if (el.dataset.pdf) a += '<button onclick="openPdf()" class="btn btn-outline"><i class="fas fa-file-pdf"></i> ' + (isAr ? 'ملف PDF' : 'PDF') + '</button>';
            if (currentGallery.length) a += '<button onclick="openLightbox(0)" class="btn btn-outline"><i class="fas fa-images"></i> ' + (isAr ? 'عرض صور المشروع' : 'View Images') + '</button>';
            document.getElementById('modalActions').innerHTML = a;

            const embed = document.getElementById('modalEmbed');
            if (isBehanceUrl(el.dataset.link)) {
                const cover = currentGallery[0] || '';
                const cardBg = (isAr ? 'الشكل الكامل للمشروع موجود على بيهانس' : 'Full project available on Behance');
                embed.style.display = 'block';
                embed.innerHTML =
                    '<div style="font-size:12px;font-weight:700;color:var(--muted-fg);margin-bottom:8px;letter-spacing:0.04em;">' + (isAr ? 'مشروع على بيهانس' : 'Behance project') + '</div>' +
                    '<div style="border:1px solid var(--border);border-radius:1rem;overflow:hidden;background:var(--card);">' +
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

            document.getElementById('projectModal').style.display = 'flex';
            document.getElementById('modalCard').style.transform = 'translateY(0) scale(1)';
            document.body.style.overflow = 'hidden';
        }

        let lbIndex = 0;
        function openLightbox(i) {
            if (!currentGallery.length) return;
            lbIndex = i;
            document.getElementById('lightboxImg').src = currentGallery[lbIndex];
            document.getElementById('lbCounter').textContent = (lbIndex + 1) + ' / ' + currentGallery.length;
            document.getElementById('lightbox').style.display = 'flex';
        }
        function lbStep(d) {
            lbIndex = (lbIndex + d + currentGallery.length) % currentGallery.length;
            document.getElementById('lightboxImg').src = currentGallery[lbIndex];
            document.getElementById('lbCounter').textContent = (lbIndex + 1) + ' / ' + currentGallery.length;
        }
        function closeLightbox() { document.getElementById('lightbox').style.display = 'none'; }
        document.getElementById('lightbox').addEventListener('click', e => { if (e.target === e.currentTarget) closeLightbox(); });

        function closeModal() {
            document.getElementById('projectModal').style.display = 'none';
            document.getElementById('modalCard').style.transform = 'translateY(20px) scale(0.95)';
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
            const lbOpen = document.getElementById('lightbox').style.display === 'flex';
            const pdfOpen = document.getElementById('pdfViewer').style.display === 'flex';
            if (e.key === 'Escape') { if (pdfOpen) closePdf(); else if (lbOpen) closeLightbox(); else closeModal(); }
            if (lbOpen && e.key === 'ArrowLeft') lbStep(-1);
            if (lbOpen && e.key === 'ArrowRight') lbStep(1);
        });

        // Contact form - AJAX submit (no page reload, no #contact fragment)
        (function () {
            const form = document.getElementById('contact-form');
            if (!form) return;
            const alertBox = document.getElementById('contact-alert');

            function showAlert(msg, ok) {
                alertBox.innerHTML = '<div style="padding:12px 20px;border-radius:12px;margin-bottom:20px;font-size:14px;font-weight:600;' +
                    (ok ? 'background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.3);color:#10b981;'
                        : 'background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);color:#ef4444;') +
                    '">' + msg + '</div>';
                alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const btn = form.querySelector('button[type="submit"]');
                const orig = btn.textContent;
                btn.disabled = true;
                btn.textContent = '...';

                fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                }).then(function (res) {
                    return res.json().catch(function () { return {}; }).then(function (data) {
                        return { ok: res.ok, data: data };
                    });
                }).then(function ({ ok, data }) {
                    if (ok && data.success) {
                        form.reset();
                        showAlert(data.message, true);
                    } else {
                        const msg = (data && data.errors)
                            ? Object.values(data.errors).flat().join(' — ')
                            : (data && data.message) || 'Error';
                        showAlert(msg, false);
                    }
                }).catch(function () {
                    showAlert('Error', false);
                }).finally(function () {
                    btn.disabled = false;
                    btn.textContent = orig;
                });
            });
        })();
    </script>
</body>
</html>

