@extends('admin.layout')

@section('title', __('admin_stats'))

@section('content')
<div class="page-header">
    <h1>{{ __('admin_stats') }}</h1>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        {{ __('admin_dashboard') }}
    </a>
</div>

<div class="card">
    <p style="margin-bottom:20px;color:var(--text-muted);font-size:14px;line-height:1.7">{{ __('admin_stats_hint') }}</p>

    <form method="POST" action="{{ route('admin.stats.save') }}">
        @csrf

        <div class="form-row">
            <div class="form-group">
                <label for="stat_projects_count">{{ __('admin_stats_projects') }}</label>
                <input type="text" id="stat_projects_count" name="stat_projects_count" class="form-control" value="{{ $stats['stat_projects_count'] }}" dir="rtl">
                <small style="color:var(--text-muted);font-size:12px">+ {{ __('admin_stats_suffix_projects') }}</small>
            </div>

            <div class="form-group">
                <label for="stat_years_experience">{{ __('admin_stats_years') }}</label>
                <input type="text" id="stat_years_experience" name="stat_years_experience" class="form-control" value="{{ $stats['stat_years_experience'] }}" dir="rtl">
                <small style="color:var(--text-muted);font-size:12px">+ {{ __('admin_stats_suffix_years') }}</small>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="stat_commitment">{{ __('admin_stats_commitment') }}</label>
                <input type="text" id="stat_commitment" name="stat_commitment" class="form-control" value="{{ $stats['stat_commitment'] }}" dir="rtl">
                <small style="color:var(--text-muted);font-size:12px">% {{ __('admin_stats_suffix_commitment') }}</small>
            </div>

            <div class="form-group">
                <label for="stat_skills_count">{{ __('admin_stats_skills') }}</label>
                <input type="text" id="stat_skills_count" name="stat_skills_count" class="form-control" value="{{ $stats['stat_skills_count'] }}" dir="rtl">
                <small style="color:var(--text-muted);font-size:12px">+ {{ __('admin_stats_suffix_skills') }}</small>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">{{ __('admin_stats_save') }}</button>
    </form>
</div>
@endsection