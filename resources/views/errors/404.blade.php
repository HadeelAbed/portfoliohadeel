<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ app()->getLocale() == 'ar' ? 'الصفحة غير موجودة — 404' : 'Page not found — 404' }} | {{ __('logo_name') }}</title>
    <meta name="robots" content="noindex, follow">
    <link rel="canonical" href="{{ url('/') }}">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
            background: #191317;
            color: #f5ecee;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 24px;
            background-image:
                radial-gradient(circle at top right, rgba(226, 164, 176, 0.16) 0%, transparent 60%),
                radial-gradient(circle at bottom left, rgba(158, 82, 104, 0.1) 0%, transparent 50%);
        }
        .box { max-width: 520px; }
        .code { font-size: clamp(5rem, 16vw, 9rem); font-weight: 900; line-height: 1; color: #e2a4b0; }
        h1 { font-size: clamp(1.5rem, 4vw, 2rem); font-weight: 700; margin: 20px 0 12px; }
        p { color: #ab98a1; line-height: 1.7; margin-bottom: 32px; }
        a.btn {
            display: inline-block; padding: 14px 32px; border-radius: 999px;
            background: linear-gradient(135deg, #b86a7f, #9f5768); color: #fff;
            font-weight: 700; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s;
        }
        a.btn:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(184, 106, 127, 0.4); }
    </style>
</head>
<body>
    <div class="box">
        <div class="code">404</div>
        <h1>{{ app()->getLocale() == 'ar' ? 'عذراً، الصفحة مش موجودة' : 'Oops, this page does not exist' }}</h1>
        <p>{{ app()->getLocale() == 'ar' ? 'يمكن يكون الرابط غلط أو الصفحة اتحذفت. ارجع للرئيسية وشوف أعمالي.' : 'The link might be broken or the page was moved. Head back home to see my work.' }}</p>
        <a class="btn" href="{{ url('/') }}">{{ __('home') }}</a>
    </div>
</body>
</html>