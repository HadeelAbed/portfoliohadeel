<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}" data-theme="dark">
<head>
    <meta charset="UTF-8" />
    @php
        $ogImage = '';
        foreach ($projects as $p) {
            if ($p->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($p->image)) {
                $ogImage = asset('storage/' . $p->image);
                break;
            }
        }
        $ogImage = $ogImage ?: asset('/og-image.png');
    @endphp
    <script>
        (function () {
            var t = localStorage.getItem('portfolio-theme');
            if (t === 'light' || t === 'dark') {
                document.documentElement.setAttribute('data-theme', t);
            } else {
                localStorage.setItem('portfolio-theme', document.documentElement.getAttribute('data-theme'));
            }
        })();
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ __('هديل عبد أبو صفية | Full Stack Developer') }}</title>
    <meta name="description" content="{{ app()->getLocale() == 'ar' ? 'هديل عبد أبو صفية — مطورة Full Stack ومصممة جرافيك من فلسطين. بناء تطبيقات ويب باستخدام Laravel و PHP، وتصميم بوستات وهويات بصرية بفوتوشوب وإليستريتور وكانفا.' : 'Hadeel Abed Abo Safiya — Full Stack Developer & Graphic Designer from Palestine. Building web apps with Laravel & PHP, and designing social posts and brand identities with Photoshop, Illustrator and Canva.' }}" />
    <meta name="keywords" content="Hadeel Abed, هديل عبد, Full Stack Developer, Laravel, PHP, Graphic Designer, Photoshop, Illustrator, Canva, Palestine, مطورة ويب, مصممة جرافيك" />
    <meta name="author" content="Hadeel Abed Abo Safiya" />
    <meta name="robots" content="index, follow, max-image-preview:large" />
    <meta name="theme-color" content="#0f1014" />
    <link rel="apple-touch-icon" href="{{ asset('/apple-touch-icon.png') }}" />
    <link rel="canonical" href="{{ url('/') }}" />
    <link rel="alternate" hreflang="ar" href="{{ url('/') }}" />
    <link rel="alternate" hreflang="en" href="{{ url('/?lang=en') }}" />
    <link rel="alternate" hreflang="x-default" href="{{ url('/') }}" />

    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Hadeel Abed | Portfolio" />
    <meta property="og:title" content="هديل عبد — مطورة ويب ومصممة جرافيك | Hadeel Abed — Developer & Designer" />
    <meta property="og:description" content="Full Stack Developer & Graphic Designer — Laravel, PHP, Photoshop, Illustrator, Canva" />
    <meta property="og:url" content="{{ url('/') }}" />
    <meta property="og:locale" content="ar_AR" />
    <meta property="og:locale:alternate" content="en_US" />
    <meta property="og:image" content="{{ $ogImage }}" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:image:alt" content="Hadeel Abed — Full Stack Developer & Graphic Designer" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Hadeel Abed — Developer & Designer" />
    <meta name="twitter:description" content="Full Stack Developer & Graphic Designer — Laravel, PHP, Photoshop, Illustrator, Canva" />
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

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Noto+Kufi+Arabic:wght@400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" media="print" onload="this.media='all'" />
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Noto+Kufi+Arabic:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    </noscript>
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --bg: #faf5f3;
            --fg: #463a40;
            --card: #ffffff;
            --card-fg: #463a40;
            --primary: #b86a7f;
            --primary-rgb: 184, 106, 127;
            --muted: #f6eeed;
            --muted-fg: #8d7c83;
            --border: #ecdde0;
            --glass-bg: rgba(255, 255, 255, 0.72);
            --glass-border: rgba(184, 106, 127, 0.14);
        }

        [data-theme="dark"] {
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
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: {{ app()->getLocale() == 'ar' ? "'Noto Kufi Arabic'" : "'Inter'" }}, sans-serif;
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

        ::selection { background-color: rgba(184, 106, 127, 0.3); }
        a { text-decoration: none; color: inherit; }
        img { max-width: 100%; display: block; }

        .glass-panel {
            background: var(--glass-bg);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid var(--glass-border);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
        }

        .text-gradient-primary {
            background: linear-gradient(135deg, #eeaebb 0%, #c47d92 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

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
            background: linear-gradient(135deg, #a5576d, var(--primary), #e2a4b0);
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
        @media (max-width: 768px) { .nav { display: none; } .mobile-menu-btn { display: flex; } .nav.mobile-open { display: block; position: fixed; top: 76px; left: 16px; right: 16px; background: var(--card); border: 1px solid var(--border); border-radius: 1.5rem; padding: 20px; box-shadow: 0 25px 50px rgba(0,0,0,0.2); z-index: 60; } .nav.mobile-open ul { flex-direction: column; gap: 18px; } }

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
            background: linear-gradient(135deg, #f3b2c2, #d88ba0, #f4a9be);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
            animation: aurora 6s ease-in-out infinite;
        }
        .hero-name-light {
            background: linear-gradient(135deg, #b86a7f 0%, #e2a4b0 50%, #b86a7f 100%, #c47d92 100%);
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
            align-items: center; background: linear-gradient(135deg, #432639, var(--primary), #191014); color: #fff; overflow: hidden;
        }
        .id-card-header::before {
            content: ''; position: absolute; inset: 0;
            background-image: radial-gradient(rgba(255,255,255,0.5) 1px, transparent 1px);
            background-size: 12px 12px; opacity: 0.1;
        }
        .id-card-avatar {
            margin-top: 4px; width: 112px; height: 112px; border-radius: 50%; padding: 3px;
            background: linear-gradient(135deg, #e2a4b0, var(--primary), #f3b8c6); position: relative;
        }
        .id-card-avatar-inner {
            width: 100%; height: 100%; border-radius: 50%;
background: linear-gradient(135deg, #b86a7f, #e3a5b2);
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
        .project-tag { font-size: 11px; font-weight: 600; padding: 4px 10px; border-radius: 9999px; background: rgba(var(--primary-rgb), 0.2); border: 1px solid rgba(var(--primary-rgb), 0.3); color: #d77f95; }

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
        .timeline { position: relative; padding-left: 40px; }
        .timeline::before { content: ''; position: absolute; left: 15px; top: 0; bottom: 0; width: 3px; background: rgba(var(--primary-rgb), 0.2); border-radius: 4px; }
        .timeline-item { position: relative; margin-bottom: 48px; padding-left: 32px; }
        .timeline-item::before { content: ''; position: absolute; left: -28px; top: 8px; width: 14px; height: 14px; border-radius: 50%; background: var(--primary); box-shadow: 0 0 12px rgba(var(--primary-rgb), 0.6); z-index: 1; }
        .timeline-year { font-family: monospace; font-size: 12px; font-weight: 700; color: var(--primary); margin-bottom: 8px; }
        .timeline-title { font-size: 20px; font-weight: 700; color: var(--fg); margin-bottom: 4px; }
        .timeline-subtitle { font-size: 14px; font-weight: 600; color: var(--muted-fg); margin-bottom: 12px; }
        .timeline-desc { font-size: 14px; color: var(--muted-fg); line-height: 1.7; max-width: 600px; }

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
        .skills-section { margin-top: 80px; }
        .skills-header { display: flex; align-items: center; gap: 12px; margin-bottom: 32px; }
        .skills-icon { width: 40px; height: 40px; border-radius: 12px; background: rgba(var(--primary-rgb), 0.1); border: 1px solid rgba(var(--primary-rgb), 0.2); display: flex; align-items: center; justify-content: center; color: var(--primary); font-size: 20px; }
        .skills-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 32px; }
        @media (max-width: 768px) { .skills-grid { grid-template-columns: 1fr; } }

        .skills-card { padding: 32px; border-radius: 2rem; border: 1px solid rgba(255, 255, 255, 0.15); box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1); display: flex; flex-direction: column; }
        .skills-card-header { display: flex; align-items: center; justify-content: space-between; padding-bottom: 16px; margin-bottom: 32px; border-bottom: 1px solid var(--border); }
        .skills-card-title { font-size: 18px; font-weight: 700; color: var(--fg); display: flex; align-items: center; gap: 8px; }
        .skills-card-badge { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--muted-fg); padding: 4px 12px; background: var(--muted); border-radius: 9999px; border: 1px solid var(--border); }

        .skill-bar-group { margin-bottom: 24px; }
        .skill-bar-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        .skill-bar-name { font-size: 13px; font-weight: 600; color: var(--fg); display: flex; align-items: center; gap: 10px; }
        .skill-bar-name .icon-box { padding: 6px; border-radius: 8px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); font-size: 14px; }
        .skill-bar-percent { font-family: monospace; font-weight: 700; font-size: 12px; color: var(--primary); padding: 2px 10px; background: rgba(var(--primary-rgb), 0.1); border-radius: 9999px; border: 1px solid rgba(var(--primary-rgb), 0.2); }
        .skill-bar-track { height: 10px; width: 100%; background: var(--muted); border-radius: 9999px; overflow: hidden; border: 1px solid var(--border); padding: 1px; }
        .skill-bar-fill { height: 100%; background: linear-gradient(90deg, #a5576d, var(--primary), #e9b1bd); border-radius: 9999px; position: relative; box-shadow: 0 0 12px rgba(var(--primary-rgb), 0.5); transition: width 1.5s ease-out; }
        .skill-bar-fill::after { content: ''; position: absolute; right: 0; top: 0; bottom: 0; width: 8px; background: #fff; border-radius: 50%; box-shadow: 0 0 8px #fff; }

        .skill-bar-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px 20px; }
        .skill-bar-tile { margin-bottom: 0; padding: 16px; border: 1px solid var(--border); border-radius: 16px; background: rgba(var(--primary-rgb), 0.03); }
        @media (max-width: 768px) { .skill-bar-grid { grid-template-columns: 1fr; } }

        .soft-skills-grid { flex: 1; display: grid; grid-template-columns: 1fr 1fr; gap: 12px; align-content: space-evenly; }
        @media (max-width: 768px) { .soft-skills-grid { grid-template-columns: 1fr; } }
        .soft-skill-tag { padding: 20px 16px; border-radius: 16px; border: 1px solid; font-size: 13px; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 10px; cursor: default; transition: transform 0.2s; text-align: center; color: var(--fg); }
        .soft-skill-tag:hover { transform: scale(1.05); }
        .soft-skill-tag .icon-box { padding: 8px; border-radius: 10px; font-size: 15px; background: var(--muted); border: 1px solid var(--border); }
        .soft-skill-tag.amber { border-color: rgba(245, 158, 11, 0.45); background: rgba(245, 158, 11, 0.14); }
        .soft-skill-tag.purple { border-color: rgba(184, 106, 127, 0.4); background: rgba(184, 106, 127, 0.14); }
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
        .testimonial-avatar { width: 48px; height: 48px; border-radius: 50%; object-fit: cover; border: 1px solid rgba(255,255,255,0.1); background: linear-gradient(135deg, #b86a7f, #e3a5b2); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 14px; }
        .testimonial-name { font-weight: 700; font-size: 14px; color: var(--fg); }
        .testimonial-role { font-size: 12px; font-weight: 500; color: var(--primary); }

        /* ============ CONTACT ============ */
        .contact-panel { padding: 48px; border-radius: 3rem; border: 1px solid rgba(255, 255, 255, 0.1); position: relative; overflow: hidden; }
        .contact-panel::before { content: ''; position: absolute; top: -160px; right: -160px; width: 384px; height: 384px; background: rgba(var(--primary-rgb), 0.2); filter: blur(120px); border-radius: 50%; pointer-events: none; }
        .contact-panel::after { content: ''; position: absolute; bottom: -160px; left: -160px; width: 384px; height: 384px; background: rgba(184, 106, 127, 0.1); filter: blur(120px); border-radius: 50%; pointer-events: none; }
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
        @media (max-width: 768px) { .dock { max-width: calc(100vw - 24px); } .dock-item { padding: 8px 10px; } }

        /* RTL adjustments */
        [dir="rtl"] .timeline { padding-left: 0; padding-right: 40px; }
        [dir="rtl"] .timeline::before { left: auto; right: 15px; }
        [dir="rtl"] .timeline-item { padding-left: 0; padding-right: 32px; }
        [dir="rtl"] .timeline-item::before { left: auto; right: -28px; }
        [dir="rtl"] .id-card-grid { text-align: right; }
        [dir="rtl"] .testimonial-quote { right: auto; left: 32px; }
    </style>
</head>
<body>

    <!-- HEADER -->
    <header class="header glass-panel" id="header">
        <div class="header-inner">
            <a href="#hero" class="logo">
                <div class="logo-icon"><div class="logo-icon-inner"><span>HA</span></div></div>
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
                <button class="theme-toggle" onclick="toggleTheme()" title="Toggle theme">☀️</button>
                @if(app()->getLocale() == 'ar')
                    <a href="{{ route('lang.switch', 'en') }}" class="lang-btn">EN</a>
                @else
                    <a href="{{ route('lang.switch', 'ar') }}" class="lang-btn">AR</a>
                @endif
                <button class="mobile-menu-btn" onclick="document.querySelector('.nav').classList.toggle('mobile-open')">☰</button>
            </div>
        </div>
    </header>

    <!-- HERO -->
    <section class="hero" id="hero">
        <div class="dot-pattern"></div>
        <div class="hero-content">
            <div class="hero-left">
                <div class="badge-available fade-in">
                    <span class="ping-dot"><span></span></span>
                    {{ __('available_for_work') }}
                </div>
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
            <div class="hero-right fade-in">
                <div class="id-card-wrapper">
                    <div class="id-card">
                        <div class="id-card-header">
                            <div class="id-card-avatar">
                                <div class="id-card-avatar-inner">HA</div>
                                <div class="online-dot"></div>
                            </div>
                        </div>
                        <div class="id-card-body">
                            <h3 class="id-card-name">{{ __('هديل عبد') }}</h3>
                            <div class="id-card-role-badge">Full Stack Developer</div>
                            <div class="id-card-divider"></div>
                            <div class="id-card-grid">
                                <div class="id-card-grid-item">
                                    <span>{{ __('specialty') }}</span>
                                    <span>{{ __('specialty_val') }}</span>
                                </div>
                                <div class="id-card-grid-item">
                                    <span>{{ __('location') }}</span>
                                    <span>{{ __('location_val') }}</span>
                                </div>
                                <div class="id-card-grid-item">
                                    <span>{{ __('experience') }}</span>
                                    <span>2+ {{ __('experience_val') }}</span>
                                </div>
                                <div class="id-card-grid-item active">
                                    <span>{{ __('status') }}</span>
                                    <span>● {{ __('status_val') }}</span>
                                </div>
                            </div>
                            <div class="id-card-barcode" id="barcode"></div>
                            <div class="id-card-footer-info">
                                <span class="mono">HA-{{ date('Y') }}-PRO</span>
                                <span class="brand">PORTFOLIO</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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
                        <div class="stat-value">{{ $projects->count() }}+</div>
                        <div class="stat-label">{{ __('projects_done') }}</div>
                    </div>
                    <div class="stat-card glass-panel fade-in">
                        <div class="stat-icon"><i class="fas fa-calendar-alt"></i></div>
                        <div class="stat-value">2+</div>
                        <div class="stat-label">{{ __('years_experience') }}</div>
                    </div>
                    <div class="stat-card glass-panel fade-in">
                        <div class="stat-icon"><i class="fas fa-heart"></i></div>
                        <div class="stat-value">100%</div>
                        <div class="stat-label">{{ __('passion') }}</div>
                    </div>
                    <div class="stat-card glass-panel fade-in">
                        <div class="stat-icon"><i class="fas fa-users"></i></div>
                        <div class="stat-value">{{ $skills->count() }}+</div>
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
            <div class="project-filters fade-in" style="display:flex;gap:12px;margin-bottom:40px;justify-content:center;flex-wrap:wrap;">
                <button class="filter-btn active" data-category="programming" onclick="filterProjects('programming', this)" style="padding:8px 24px;border-radius:9999px;border:1px solid var(--border);background:var(--primary);color:#fff;font-size:13px;font-weight:600;cursor:pointer;transition:all 0.3s;">
                    <i class="fas fa-laptop-code"></i> {{ __('programming_projects') }}
                </button>
                <button class="filter-btn" data-category="design" onclick="filterProjects('design', this)" style="padding:8px 24px;border-radius:9999px;border:1px solid var(--border);background:transparent;color:var(--fg);font-size:13px;font-weight:600;cursor:pointer;transition:all 0.3s;">
                    <i class="fas fa-palette"></i> {{ __('design_projects') }}
                </button>
            </div>
            @endif
            <div class="projects-grid" id="projectsGrid">
                @forelse($projects as $index => $project)
                    @php
                        $gallery = collect();
                        if ($project->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($project->image)) {
                            $gallery->push(asset('storage/' . $project->image));
                        }
                        foreach (($project->images ?? []) as $gImg) {
                            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($gImg)) {
                                $gallery->push(asset('storage/' . $gImg));
                            }
                        }
                    @endphp
                    <div class="project-card {{ $index % 3 == 0 ? 'col-7' : 'col-5' }} fade-in project-item @if($gallery->isEmpty())no-image @endif" data-category="{{ $project->category }}" onclick="openModal(this)" data-title-ar="{{ $project->title_ar }}" data-title-en="{{ $project->title_en }}" data-desc-ar="{{ $project->description_ar }}" data-desc-en="{{ $project->description_en }}" data-tags-ar="{{ $project->tags_ar }}" data-tags-en="{{ $project->tags_en }}" data-gallery='{{ $gallery->isNotEmpty() ? json_encode($gallery->values()->all()) : '[]' }}' data-link="{{ $project->link }}" data-github="{{ $project->github_link }}" data-pdf="{{ $project->pdf ? asset('storage/' . $project->pdf) : '' }}">
                        @if($project->pdf)
                            <div class="project-pdf-badge"><i class="fas fa-file-pdf"></i> PDF</div>
                        @endif
                        @if($gallery->isNotEmpty())
                            <div class="project-bg"><img src="{{ $gallery->first() }}" alt="{{ $project->title }}" loading="lazy" /></div>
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
                                <div class="project-arrow">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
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
    <section class="section" id="career" style="background: var(--muted);">
        <div class="container">
            <div class="section-header fade-in">
                <h2 class="section-title">{{ __('career_label') }}</h2>
                <p class="section-subtitle">{{ __('career_subtitle') }}</p>
            </div>
            <div class="timeline">
                @forelse($careers as $career)
                    <div class="timeline-item fade-in">
                        <div class="timeline-year">{{ $career->date }}</div>
                        <h3 class="timeline-title">{{ $career->role }}</h3>
                        <p class="timeline-subtitle">{{ $career->company }}</p>
                        <p class="timeline-desc">{{ $career->description }}</p>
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
                                <span class="edu-badge {{ $education->badge_color }}">🏅 {{ $education->badge }}</span>
                            @endif
                        </div>
                        <h3 class="edu-degree">{{ $education->title }}</h3>
                        <div class="edu-meta">
                            <span class="school">🏛 {{ $education->school }}</span>
                            <span>•</span>
                            <span class="year">📅 {{ $education->year }}</span>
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
                    <h3 style="font-size: 24px; font-weight: 800; letter-spacing: -0.01em;">{{ __('skills_label_section') }}</h3>
                </div>
                <div class="skills-grid">
                    <div class="skills-card glass-panel fade-in">
                        <div class="skills-card-header">
                            <h4 class="skills-card-title">🖥️ {{ __('technical_arsenal') }}</h4>
                            <span class="skills-card-badge">{{ __('proficiency') }}</span>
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
                            <h4 class="skills-card-title">🧠 {{ __('professional_traits') }}</h4>
                            <span class="skills-card-badge">{{ __('core_competencies') }}</span>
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
                            <img src="{{ asset('storage/' . $certificate->image) }}" alt="{{ $certificate->title }}" class="edu-cert-img" onclick="currentGallery=[this.src];openLightbox(0)" onerror="this.remove()">
                        @endif
                        <div class="edu-card-header">
                            <div class="edu-icon"><i class="fas fa-award"></i></div>
                        </div>
                        <h3 class="edu-degree">{{ $certificate->title }}</h3>
                        @if($certificate->date)
                            <div class="edu-meta">
                                <span class="year">📅 {{ $certificate->date }}</span>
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
    <section class="section" id="testimonials" style="background: var(--muted);">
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
                    <div class="logo-icon"><div class="logo-icon-inner"><span>HA</span></div></div>
                    <span style="font-weight: 800; font-size: 16px; color: var(--fg);">{{ __('logo_name') }}</span>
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
    <button class="back-to-top" id="backToTop" onclick="window.scrollTo({top:0,behavior:'smooth'})">↑</button>

    <!-- FLOATING DOCK -->
    <div class="dock glass-panel" id="dock">
        <div class="dock-item" onclick="scrollToSection('hero')"><span class="dock-label">Home</span><span class="dock-icon"><i class="fas fa-home"></i></span></div>
        <div class="dock-item" onclick="scrollToSection('about')"><span class="dock-label">About</span><span class="dock-icon"><i class="fas fa-user"></i></span></div>
        <div class="dock-item" onclick="scrollToSection('services')"><span class="dock-label">Services</span><span class="dock-icon"><i class="fas fa-briefcase"></i></span></div>
        <div class="dock-item" onclick="scrollToSection('projects')"><span class="dock-label">Projects</span><span class="dock-icon"><i class="fas fa-folder"></i></span></div>
        <div class="dock-item" onclick="scrollToSection('skills')"><span class="dock-label">Skills</span><span class="dock-icon"><i class="fas fa-code"></i></span></div>
        <div class="dock-item" onclick="scrollToSection('contact')"><span class="dock-label">Contact</span><span class="dock-icon"><i class="fas fa-envelope"></i></span></div>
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
            localStorage.setItem('portfolio-theme', next);
            document.querySelector('.theme-toggle').textContent = next === 'dark' ? '☀️' : '🌙';
            updateHeroName();
        }

        (function initThemeUI() {
            const dark = document.documentElement.getAttribute('data-theme') === 'dark';
            document.querySelector('.theme-toggle').textContent = dark ? '☀️' : '🌙';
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
        function scrollToSection(id) {
            document.getElementById(id)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        // Generate barcode bars
        const barcode = document.getElementById('barcode');
        for (let i = 0; i < 36; i++) {
            const bar = document.createElement('div');
            const w = i % 4 === 0 ? 3.5 : i % 2 === 0 ? 2 : 1;
            const h = 50 + Math.sin(i * 1.4) * 45;
            bar.style.cssText = `width:${w}px; height:${h}%; background:var(--fg); border-radius:1px;`;
            barcode.appendChild(bar);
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

        // Header hide/show
        let lastScroll = 0;
        const header = document.getElementById('header');
        const dock = document.getElementById('dock');
        const backToTop = document.getElementById('backToTop');

        window.addEventListener('scroll', () => {
            const cur = window.scrollY;
            if (cur > lastScroll && cur > 80) {
                header.classList.add('hidden');
            } else {
                header.classList.remove('hidden');
            }
            lastScroll = cur;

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
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.style.background = 'transparent';
                b.style.color = 'var(--fg)';
            });
            btn.style.background = 'var(--primary)';
            btn.style.color = '#fff';

            document.querySelectorAll('.project-item').forEach(card => {
                if (card.dataset.category === category) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        // Default: show only active filter's category (or all if none active)
        document.addEventListener('DOMContentLoaded', function() {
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
