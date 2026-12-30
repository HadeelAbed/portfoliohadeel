<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - {{ __('admin_panel') }}</title>
    <style>
        :root {
            --bg-primary: #0f1014;
            --bg-card: #16171b;
            --bg-input: #1e1f25;
            --bg-sidebar: #121318;
            --border: #2a2b33;
            --text-primary: #f1f1f4;
            --text-secondary: #9394a1;
            --text-muted: #6b6c78;
            --accent: #b86a7f;
            --accent-hover: #9f5768;
            --accent-soft: rgba(184, 106, 127, 0.12);
            --danger: #ef4444;
            --danger-hover: #dc2626;
            --success: #22c55e;
            --warning: #f59e0b;
            --sidebar-width: 240px;
        }

        :root[data-theme="light"] {
            --bg-primary: #f2f3f7;
            --bg-card: #ffffff;
            --bg-input: #ffffff;
            --bg-sidebar: #ffffff;
            --border: #e3e6ee;
            --text-primary: #1f2430;
            --text-secondary: #4a5160;
            --text-muted: #9aa1af;
            --accent: #b86a7f;
            --accent-hover: #9f5768;
            --accent-soft: rgba(184, 106, 127, 0.1);
            --danger: #dc2626;
            --danger-hover: #b91c1c;
            --success: #16a34a;
            --warning: #d97706;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
        }

        html[dir="rtl"] body {
            font-family: 'Segoe UI', Tahoma, 'Inter', sans-serif;
        }

        html[dir="rtl"] table th,
        html[dir="rtl"] table td {
            text-align: right;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 100;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
        }

        html[dir="rtl"] .sidebar {
            left: auto;
            right: 0;
            border-right: none;
            border-left: 1px solid var(--border);
        }

        .sidebar-brand {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border);
        }

        .sidebar-brand h2 {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .sidebar-brand span {
            color: var(--accent);
        }

        .sidebar-nav {
            flex: 1;
            padding: 1rem 0;
            overflow-y: auto;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.7rem 1.5rem;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }

        .sidebar-nav a:hover {
            background: var(--accent-soft);
            color: var(--text-primary);
        }

        .sidebar-nav a.active {
            background: var(--accent-soft);
            color: var(--accent);
            border-left-color: var(--accent);
        }

        .sidebar-nav a svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        .sidebar-divider {
            height: 1px;
            background: var(--border);
            margin: 0.5rem 1.5rem;
        }

        .sidebar-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--border);
        }

        .sidebar-footer .user-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .sidebar-footer .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--accent-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent);
            font-weight: 700;
            font-size: 0.85rem;
        }

        .sidebar-footer .user-name {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        .sidebar-footer .user-role {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            min-height: 100vh;
        }

        html[dir="rtl"] .main-content {
            margin-left: 0;
            margin-right: var(--sidebar-width);
        }

        .topbar {
            padding: 1rem 2rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--bg-card);
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-title {
            font-size: 1.2rem;
            font-weight: 700;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .hamburger {
            display: none;
            background: none;
            border: none;
            color: var(--text-primary);
            cursor: pointer;
            padding: 0.5rem;
        }

        .hamburger svg {
            width: 24px;
            height: 24px;
        }

        .page-content {
            padding: 2rem;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.55rem 1.1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn svg {
            width: 16px;
            height: 16px;
        }

        .btn-primary {
            background: var(--accent);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--accent-hover);
        }

        .btn-success {
            background: var(--success);
            color: #fff;
        }

        .btn-success:hover {
            background: #16a34a;
        }

        .btn-danger {
            background: var(--danger);
            color: #fff;
        }

        .btn-danger:hover {
            background: var(--danger-hover);
        }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--text-secondary);
        }

        .btn-outline:hover {
            border-color: var(--text-secondary);
            color: var(--text-primary);
        }

        .btn-sm {
            padding: 0.35rem 0.7rem;
            font-size: 0.8rem;
        }

        /* Cards */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.5rem;
        }

        /* Forms */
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

        .form-control {
            width: 100%;
            padding: 0.7rem 1rem;
            background: var(--bg-input);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text-primary);
            font-size: 0.9rem;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }

        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(184, 106, 127, 0.15);
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%239394a1' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10l-5 5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            padding-right: 2.5rem;
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-check input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--accent);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        /* Tables */
        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th,
        table td {
            padding: 0.85rem 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        table th {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        table td {
            font-size: 0.9rem;
        }

        table tr:last-child td {
            border-bottom: none;
        }

        table tr:hover td {
            background: rgba(255, 255, 255, 0.02);
        }

        .actions {
            display: flex;
            gap: 0.5rem;
        }

        /* Alerts */
        .alert {
            padding: 0.75rem 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #86efac;
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fca5a5;
        }

        .error-text {
            color: #fca5a5;
            font-size: 0.8rem;
            margin-top: 0.35rem;
        }

        /* Badge */
        .badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-accent {
            background: var(--accent-soft);
            color: var(--accent);
        }

        .badge-success {
            background: rgba(34, 197, 94, 0.12);
            color: var(--success);
        }

        /* Page Header */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .page-header h1 {
            font-size: 1.5rem;
            font-weight: 700;
        }

        .page-header-actions {
            display: flex;
            gap: 0.75rem;
        }

        /* Responsive */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 99;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            html[dir="rtl"] .sidebar {
                transform: translateX(100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-overlay.active {
                display: block;
            }

            .main-content {
                margin-left: 0;
                margin-right: 0;
            }

            .hamburger {
                display: block;
            }

            .page-content {
                padding: 1.25rem;
            }

            .topbar {
                padding: 1rem 1.25rem;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/hadeel-brand.css') }}?v=9">
    <script>try { document.documentElement.dataset.theme = localStorage.getItem('admin-theme-v3') || 'light'; } catch (e) {}</script>
    <link rel="icon" type="image/svg+xml" sizes="any" href="{{ asset('brand/hadeel-dove.svg') }}?v=3">
<style id="admin-responsive-v2">
    /* Admin-only responsive layout. Preserve the existing brand and routes. */
    .main-content { flex: 1 1 0; min-width: 0; max-width: calc(100% - var(--sidebar-width)); }
    .main-content .page-content { min-width: 0; width: 100%; padding: clamp(14px, 2.4vw, 32px); overflow-wrap: anywhere; }
    .main-content .topbar { gap: 12px; min-width: 0; flex-wrap: wrap; }
    .main-content .topbar-title { flex: 1 1 auto; min-width: 0; overflow-wrap: anywhere; }
    .main-content .topbar-actions, .main-content .page-header-actions { flex-wrap: wrap; gap: 8px; min-width: 0; }
    .main-content :is(.card,.stat-card,.wp-card,.studio-card,.ia-box,.ig-card,.form-group) { min-width: 0; max-width: 100%; }
    .main-content :is(.wp-head,.wp-row,.wp-tools,.studio-head,.studio-row,.ia-section-head,.ia-tools) > * { min-width: 0; max-width: 100%; }
    .main-content :is(.wp-grid,.wp-summary,.wp-slide-grid,.stats-grid,.ia-grid) > * { min-width: 0; overflow-wrap: anywhere; }
    .main-content .wp-grid { grid-template-columns: repeat(auto-fit,minmax(min(100%,170px),1fr)); }
    .main-content .wp-summary { grid-template-columns: repeat(auto-fit,minmax(min(100%,130px),1fr)); }
    .main-content .wp-slide-grid { grid-template-columns: repeat(auto-fit,minmax(min(100%,210px),1fr)); }
    .main-content :is(.table-wrapper,.studio-table,.ia-table-wrap) { max-width: 100%; min-width: 0; overflow-x: auto; }
    .main-content :is(input:not([type=checkbox]):not([type=radio]),textarea,select,iframe,video,img) { max-width: 100%; }
    .main-content :is(.wp-day,.wp-card) { scroll-margin-top: 95px; }
    @media (max-width: 1024px) {
        html[dir] .main-content { margin: 0; width: 100%; max-width: 100%; min-width: 0; }
        html[dir] .sidebar { width: min(var(--sidebar-width),calc(100% - 40px)); max-width: 100%; transform: none; visibility: hidden; pointer-events: none; }
        html[dir] .sidebar.open { transform: none; visibility: visible; pointer-events: auto; }
        .sidebar-overlay.active { display: block; }
        .main-content .hamburger { display: inline-flex; align-items: center; justify-content: center; flex: 0 0 auto; min-width: 44px; min-height: 44px; }
        .main-content .topbar { padding: 10px 16px; }
        .main-content .topbar-title { font-size: 1.05rem; }
        .main-content .page-header { flex-wrap: wrap; }
    }
    @media (max-width: 600px) {
        .main-content .topbar { display: grid; grid-template-columns: auto minmax(0,1fr); gap: 6px 10px; padding: 8px 12px; }
        .main-content .topbar-title { line-height: 1.35; }
        .main-content .topbar-actions { grid-column: 1 / -1; justify-content: flex-start; gap: 8px; }
        .main-content .topbar-actions .btn { min-height: 38px; padding: 6px 10px; }
        .main-content .page-content { padding: 12px; }
        .main-content :is(.wp,.studio,.ia,.ig) h1 { font-size: clamp(1.45rem,5.6vw,1.9rem); line-height: 1.4; }
        .main-content :is(.wp-head,.studio-head) { display: flex; flex-direction: column; align-items: stretch; gap: 10px; }
        .main-content .wp-grid { grid-template-columns: repeat(auto-fit,minmax(min(100%,136px),1fr)); gap: 8px; }
        .main-content .wp-summary { grid-template-columns: repeat(auto-fit,minmax(min(100%,112px),1fr)); gap: 8px; }
        .main-content .wp-slide-grid { grid-template-columns: minmax(0,1fr); }
        .main-content :is(.wp-card,.studio-card,.ia-box,.card) { padding: 14px; }
        .main-content .wp-day { padding: 10px; }
        .main-content .wp-grid small { font-size: .76rem; }
        .main-content .wp-card { scroll-margin-top: 126px; }
        .main-content .wp-tools, .main-content .studio-buttons { gap: 7px; flex-wrap: wrap; }
        .main-content .wp select { min-height: 40px; }
        .main-content .form-row { grid-template-columns: minmax(0,1fr); }
        .main-content .stats-grid { grid-template-columns: repeat(auto-fit,minmax(min(100%,145px),1fr)); }
        .main-content .stat-card { display: flex; flex-wrap: nowrap; align-items: center; gap: 8px; padding: 12px; }
        .main-content .stat-card .stat-icon { flex: 0 0 36px; width: 36px; height: 36px; }
        .main-content .stat-card .stat-info { flex: 1 1 0; min-width: 0; }
        .main-content .stat-card .stat-label { white-space: normal; overflow-wrap: anywhere; font-size: .78rem; line-height: 1.4; }
        .main-content .stat-card .stat-value { font-size: 1.4rem; line-height: 1.2; }
    }
</style>

</head>
<body>
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <h2><img class="brand-dove" src="{{ asset('brand/hadeel-dove.svg') }}" alt="" width="38" height="44">{{ __('admin_panel') }}</h2>
        </div>

        <nav class="sidebar-nav">
            <a href="{{ route('admin.content-studio.index') }}" class="{{ request()->routeIs('admin.content-studio.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3Z"/><path d="m19 14 1 2.5 2.5 1-2.5 1L19 21l-1-2.5-2.5-1 2.5-1L19 14Z"/></svg>
                {{ app()->getLocale() === 'ar' ? 'استوديو المحتوى' : 'Content Studio' }}
            </a>
            <a href="{{ route('admin.instagram.index') }}" class="{{ request()->routeIs('admin.instagram.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".8" fill="currentColor" stroke="none"/></svg>
                {{ app()->getLocale() === 'ar' ? 'أتمتة إنستغرام' : 'Instagram Automation' }}
            </a>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                {{ __('admin_dashboard') }}
            </a>

            <div class="sidebar-divider"></div>

            <a href="{{ route('admin.projects.index') }}" class="{{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                {{ __('admin_projects') }}
            </a>

            <a href="{{ route('admin.skills.index') }}" class="{{ request()->routeIs('admin.skills.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                {{ __('admin_skills') }}
            </a>

            <a href="{{ route('admin.careers.index') }}" class="{{ request()->routeIs('admin.careers.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                {{ __('admin_careers') }}
            </a>

            <a href="{{ route('admin.educations.index') }}" class="{{ request()->routeIs('admin.educations.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                {{ __('admin_educations') }}
            </a>

            <a href="{{ route('admin.certificates.index') }}" class="{{ request()->routeIs('admin.certificates.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>
                {{ __('admin_certificates') }}
            </a>

            <a href="{{ route('admin.testimonials.index') }}" class="{{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                {{ __('admin_testimonials') }}
            </a>

            <a href="{{ route('admin.texts.index') }}" class="{{ request()->routeIs('admin.texts.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7V4h16v3"/><line x1="9" y1="20" x2="15" y2="20"/><line x1="12" y1="4" x2="12" y2="20"/></svg>
                {{ __('admin_site_texts') }}
            </a>

            <a href="{{ route('admin.stats.index') }}" class="{{ request()->routeIs('admin.stats.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="20" x2="12" y2="10"/><line x1="18" y1="20" x2="18" y2="4"/><line x1="6" y1="20" x2="6" y2="16"/></svg>
                {{ __('admin_stats') }}
            </a>

            <a href="{{ route('admin.messages.index') }}" class="{{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                {{ __('admin_messages') }}
            </a>

            <div class="sidebar-divider"></div>

            <a href="{{ route('home') }}" target="_blank">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                {{ __('admin_view_portfolio') }}
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar">{{ substr(session('admin_name', 'A'), 0, 1) }}</div>
                <div>
                    <div class="user-name">{{ session('admin_name', __('admin_panel')) }}</div>
                    <div class="user-role">{{ __('admin_administrator') }}</div>
                </div>
            </div>
        </div>
    </aside>

    <main class="main-content">
        <div class="topbar">
            <button class="hamburger" onclick="toggleSidebar()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
            <div class="topbar-title">@yield('title', __('admin_dashboard'))</div>
            <div class="topbar-actions">
                <button type="button" class="btn btn-outline btn-sm" id="themeToggle" onclick="toggleAdminTheme()" title="Theme"></button>
                <a href="{{ route('lang.switch', app()->getLocale() === 'ar' ? 'en' : 'ar') }}" class="btn btn-outline btn-sm">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                    {{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        {{ __('admin_logout') }}
                    </button>
                </form>
            </div>
        </div>

        <div class="page-content">
            @if(session('success'))
                <div class="alert alert-success">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px;flex-shrink:0"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px;flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('sidebarOverlay').classList.toggle('active');
        }

        var ICON_SUN = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>';
        var ICON_MOON = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>';

        function setAdminTheme(t) {
            document.documentElement.dataset.theme = t;
            try { localStorage.setItem('admin-theme-v3', t); } catch (e) {}
            document.getElementById('themeToggle').innerHTML = t === 'light' ? ICON_MOON : ICON_SUN;
        }

        function toggleAdminTheme() {
            setAdminTheme(document.documentElement.dataset.theme === 'light' ? 'dark' : 'light');
        }

        // Compress large images in the browser before sending them to the server.
        // PDFs are intentionally left untouched.
        function compressAdminImage(file) {
            if (!file.type.startsWith('image/') || file.size <= 900 * 1024) {
                return Promise.resolve(file);
            }

            return new Promise(resolve => {
                const reader = new FileReader();
                reader.onload = () => {
                    const image = new Image();
                    image.onload = () => {
                        const maxWidth = 1800;
                        const maxHeight = 1400;
                        const scale = Math.min(1, maxWidth / image.naturalWidth, maxHeight / image.naturalHeight);
                        const canvas = document.createElement('canvas');
                        canvas.width = Math.max(1, Math.round(image.naturalWidth * scale));
                        canvas.height = Math.max(1, Math.round(image.naturalHeight * scale));
                        canvas.getContext('2d').drawImage(image, 0, 0, canvas.width, canvas.height);
                        canvas.toBlob(blob => {
                            if (!blob || blob.size >= file.size) {
                                resolve(file);
                                return;
                            }
                            const name = file.name.replace(/\.[^.]+$/, '') + '.webp';
                            resolve(new File([blob], name, { type: 'image/webp', lastModified: Date.now() }));
                        }, 'image/webp', 0.82);
                    };
                    image.onerror = () => resolve(file);
                    image.src = reader.result;
                };
                reader.onerror = () => resolve(file);
                reader.readAsDataURL(file);
            });
        }

        document.querySelectorAll('form[enctype="multipart/form-data"]').forEach(form => {
            form.addEventListener('submit', async event => {
                if (form.dataset.uploadPrepared === 'true') return;
                event.preventDefault();
                form.dataset.uploadPrepared = 'true';
                form.setAttribute('aria-busy', 'true');
                const submit = form.querySelector('button[type="submit"]');
                const originalText = submit?.textContent;
                if (submit) {
                    submit.disabled = true;
                    submit.textContent = '{{ app()->getLocale() === "ar" ? "جارٍ تجهيز الملفات…" : "Preparing files…" }}';
                }

                for (const input of form.querySelectorAll('input[type="file"]')) {
                    if (!input.files?.length) continue;
                    const compressed = await Promise.all([...input.files].map(compressAdminImage));
                    const transfer = new DataTransfer();
                    compressed.forEach(file => transfer.items.add(file));
                    input.files = transfer.files;
                }

                HTMLFormElement.prototype.submit.call(form);
                if (submit) submit.textContent = originalText;
            });
        });

        (function () {
        setAdminTheme(document.documentElement.dataset.theme || 'light');
        })();
    </script>
</body>
</html>
