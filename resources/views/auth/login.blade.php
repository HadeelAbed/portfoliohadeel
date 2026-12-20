<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('admin_login_title') }} - {{ __('admin_panel') }}</title>
    <style>
        :root {
            --bg-primary: #0f1014;
            --bg-card: #16171b;
            --bg-input: #1e1f25;
            --border: #2a2b33;
            --text-primary: #f1f1f4;
            --text-secondary: #9394a1;
            --accent: #b86a7f;
            --accent-hover: #9f5768;
            --danger: #ef4444;
            --success: #22c55e;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        html[dir="rtl"] body {
            font-family: 'Segoe UI', Tahoma, 'Inter', sans-serif;
            text-align: right;
        }

        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 2rem;
        }

        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-header h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .login-header p {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .login-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 2rem;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text-secondary);
            margin-bottom: 0.5rem;
        }

        .form-group input {
            width: 100%;
            padding: 0.75rem 1rem;
            background: var(--bg-input);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text-primary);
            font-size: 0.95rem;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }

        .form-group input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(184, 106, 127, 0.15);
        }

        .form-group input::placeholder {
            color: var(--text-secondary);
            opacity: 0.6;
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.25rem;
        }

        .form-check input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--accent);
        }

        .form-check label {
            font-size: 0.85rem;
            color: var(--text-secondary);
        }

        .btn-login {
            width: 100%;
            padding: 0.75rem;
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
        }

        .btn-login:hover {
            background: var(--accent-hover);
        }

        .btn-login:active {
            transform: scale(0.98);
        }

        .alert {
            padding: 0.75rem 1rem;
            border-radius: 8px;
            margin-bottom: 1.25rem;
            font-size: 0.85rem;
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fca5a5;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #86efac;
        }

        .error-text {
            color: #fca5a5;
            font-size: 0.8rem;
            margin-top: 0.35rem;
        }

        .lang-switch {
            position: fixed;
            top: 1.25rem;
            right: 1.25rem;
        }

        html[dir="rtl"] .lang-switch {
            right: auto;
            left: 1.25rem;
        }

        .lang-switch a {
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.85rem;
            border: 1px solid var(--border);
            padding: 0.45rem 0.9rem;
            border-radius: 8px;
            background: var(--bg-card);
            transition: color 0.2s, border-color 0.2s;
        }

        .lang-switch a:hover {
            color: var(--accent);
            border-color: var(--accent);
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/hadeel-brand.css') }}?v=6">
    <link rel="icon" type="image/svg+xml" sizes="any" href="{{ asset('brand/hadeel-dove.svg') }}?v=3">
</head>
<body>
    <div class="lang-switch">
        <a href="{{ route('lang.switch', app()->getLocale() === 'ar' ? 'en' : 'ar') }}">{{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}</a>
    </div>
    <div class="login-container">
        <div class="login-header">
            <img class="brand-dove" src="{{ asset('brand/hadeel-dove.svg') }}" alt="" width="73" height="85">
            <h1>{{ __('admin_login_title') }}</h1>
            <p>{{ __('admin_login_subtitle') }}</p>
        </div>

        <div class="login-card">
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label for="email">{{ __('admin_email') }}</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="admin@example.com"
                        required
                        autofocus
                    >
                    @error('email')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">{{ __('admin_password') }}</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="{{ __('admin_password_placeholder') }}"
                        required
                    >
                    @error('password')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">{{ __('admin_remember') }}</label>
                </div>

                <button type="submit" class="btn-login">{{ __('admin_sign_in') }}</button>
            </form>
        </div>
    </div>
</body>
</html>
