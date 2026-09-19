@extends('admin.layout')

@section('title', __('admin_dashboard'))

@section('content')
<div class="page-header">
    <h1>{{ __('admin_dashboard') }}</h1>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon stat-icon-accent">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
        </div>
        <div class="stat-info">
            <div class="stat-value">{{ $totalProjects ?? 0 }}</div>
            <div class="stat-label">{{ __('admin_total_projects') }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-icon-success">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
        </div>
        <div class="stat-info">
            <div class="stat-value">{{ $totalSkills ?? 0 }}</div>
            <div class="stat-label">{{ __('admin_total_skills') }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-icon-warning">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
        </div>
        <div class="stat-info">
            <div class="stat-value">{{ $programmingProjects ?? 0 }}</div>
            <div class="stat-label">{{ __('admin_programming_projects') }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-icon-pink">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>
        </div>
        <div class="stat-info">
            <div class="stat-value">{{ $designProjects ?? 0 }}</div>
            <div class="stat-label">{{ __('admin_design_projects') }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-icon-info">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
        </div>
        <div class="stat-info">
            <div class="stat-value">{{ $totalCareers ?? 0 }}</div>
            <div class="stat-label">{{ __('admin_careers_count') }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-icon-accent">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
        </div>
        <div class="stat-info">
            <div class="stat-value">{{ $totalEducations ?? 0 }}</div>
            <div class="stat-label">{{ __('admin_educations_count') }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-icon-success">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        </div>
        <div class="stat-info">
            <div class="stat-value">{{ $totalTestimonials ?? 0 }}</div>
            <div class="stat-label">{{ __('admin_testimonials_count') }}</div>
        </div>
    </div>
</div>

<div class="card" style="margin-top:1.5rem">
    <h2 style="font-size:1.1rem;font-weight:700;margin-bottom:0.25rem">{{ __('admin_sections') }}</h2>
    <p style="font-size:0.85rem;color:var(--text-muted);margin-bottom:1.25rem">{{ __('admin_section_hint') }}</p>
    <div class="sections-grid">
        @foreach(\App\Models\Setting::SECTIONS as $sec)
            <div class="section-card">
                <div>
                    <div style="font-weight:600">{{ __('admin_' . $sec) }}</div>
                    @if($sectionVisible[$sec] ?? true)
                        <span class="badge badge-success">{{ __('admin_visible') }}</span>
                    @else
                        <span class="badge" style="background:rgba(107,108,120,0.15);color:var(--text-muted)">{{ __('admin_hidden') }}</span>
                    @endif
                </div>
                @include('admin._section-toggle', ['section' => $sec])
            </div>
        @endforeach
    </div>
</div>

<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1.25rem;
    }

    .stat-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: border-color 0.2s;
    }

    .stat-card:hover {
        border-color: var(--accent);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .stat-icon svg {
        width: 22px;
        height: 22px;
    }

    .stat-icon-accent {
        background: rgba(184, 106, 127, 0.12);
        color: var(--accent);
    }

    .stat-icon-success {
        background: rgba(34, 197, 94, 0.12);
        color: var(--success);
    }

    .stat-icon-warning {
        background: rgba(245, 158, 11, 0.12);
        color: var(--warning);
    }

    .stat-icon-pink {
        background: rgba(236, 72, 153, 0.12);
        color: #ec4899;
    }

    .stat-icon-info {
        background: rgba(56, 189, 248, 0.12);
        color: #d999ac;
    }

    .stat-value {
        font-size: 1.75rem;
        font-weight: 700;
        line-height: 1;
    }

    .stat-label {
        font-size: 0.8rem;
        color: var(--text-secondary);
        margin-top: 0.25rem;
    }

    .sections-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 0.75rem;
    }

    .section-card {
        background: var(--bg-primary);
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 1rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }
</style>
@endsection
