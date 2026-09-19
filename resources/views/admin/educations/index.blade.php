@extends('admin.layout')

@section('title', __('admin_educations'))

@section('content')
<div class="page-header">
    <h1>{{ __('admin_educations') }}</h1>
    <div class="page-header-actions">
        @include('admin._section-toggle', ['section' => 'educations'])
        <a href="{{ route('admin.educations.create') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            {{ __('admin_add_education') }}
        </a>
    </div>
</div>

<div class="card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('admin_title') }}</th>
                    <th>{{ __('admin_school') }}</th>
                    <th>{{ __('admin_year') }}</th>
                    <th>{{ __('admin_badge') }}</th>
                    <th>{{ __('admin_status') }}</th>
                    <th>{{ __('admin_actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($educations as $education)
                    <tr>
                        <td>{{ $education->id }}</td>
                        <td>
                            <div style="font-weight:600">{{ $education->title_en ?? $education->title }}</div>
                            <div style="font-size:0.8rem;color:var(--text-muted)">{{ $education->title_ar ?? '' }}</div>
                        </td>
                        <td>
                            <div style="font-weight:600">{{ $education->school_en ?? $education->school }}</div>
                            <div style="font-size:0.8rem;color:var(--text-muted)">{{ $education->school_ar ?? '' }}</div>
                        </td>
                        <td>{{ $education->year_en ?? $education->year }}</td>
                        <td>
                            <span class="badge" style="background:{{ $education->badge_color === 'green' ? 'rgba(34,197,94,0.12)' : 'rgba(184,106,127,0.12)' }};color:{{ $education->badge_color === 'green' ? 'var(--success)' : 'var(--accent)' }}">{{ $education->badge_en ?? $education->badge }}</span>
                        </td>
                        <td>
                            <div style="display:flex;align-items:center;gap:0.5rem">
                                @if($education->is_visible)
                                    <span class="badge badge-success">{{ __('admin_visible') }}</span>
                                @else
                                    <span class="badge" style="background:rgba(107,108,120,0.15);color:var(--text-muted)">{{ __('admin_hidden') }}</span>
                                @endif
                                <form method="POST" action="{{ route('admin.educations.toggle', $education) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $education->is_visible ? 'btn-outline' : 'btn-success' }}">
                                        {{ $education->is_visible ? __('admin_hide') : __('admin_show') }}
                                    </button>
                                </form>
                            </div>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.educations.edit', $education) }}" class="btn btn-outline btn-sm">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    {{ __('admin_edit') }}
                                </a>
                                <form method="POST" action="{{ route('admin.educations.destroy', $education) }}" onsubmit="return confirm('{{ __('admin_confirm_delete') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                        {{ __('admin_delete') }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;color:var(--text-muted);padding:3rem">
                            {{ __('admin_no_educations') }} <a href="{{ route('admin.educations.create') }}" style="color:var(--accent)">{{ __('admin_create_one') }}</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($educations, 'links') && $educations->hasPages())
        <div style="margin-top:1rem;padding-top:1rem;border-top:1px solid var(--border)">
            {{ $educations->links() }}
        </div>
    @endif
</div>
@endsection