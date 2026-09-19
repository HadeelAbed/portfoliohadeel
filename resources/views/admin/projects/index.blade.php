@extends('admin.layout')

@section('title', __('admin_projects'))

@section('content')
<div class="page-header">
    <h1>{{ __('admin_projects') }}</h1>
    <div class="page-header-actions">
        @include('admin._section-toggle', ['section' => 'projects'])
        <form method="POST" action="{{ route('admin.sections.category.toggle', 'programming') }}">
            @csrf
            <button type="submit" class="btn btn-sm {{ $programmingVisible ? 'btn-success' : 'btn-outline' }}" title="{{ $programmingVisible ? __('admin_hide_programming') : __('admin_show_programming') }}">
                <i class="fas fa-laptop-code" style="margin-right:6px"></i>{{ $programmingVisible ? __('admin_hide_programming') : __('admin_show_programming') }}
            </button>
        </form>
        <form method="POST" action="{{ route('admin.sections.category.toggle', 'design') }}">
            @csrf
            <button type="submit" class="btn btn-sm {{ $designVisible ? 'btn-success' : 'btn-outline' }}" title="{{ $designVisible ? __('admin_hide_design') : __('admin_show_design') }}">
                <i class="fas fa-palette" style="margin-right:6px"></i>{{ $designVisible ? __('admin_hide_design') : __('admin_show_design') }}
            </button>
        </form>
        <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            {{ __('admin_add_project') }}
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
                    <th>{{ __('admin_category') }}</th>
                    <th>{{ __('admin_tags') }}</th>
                    <th>{{ __('admin_status') }}</th>
                    <th>{{ __('admin_actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $project)
                    <tr>
                        <td>{{ $project->id }}</td>
                        <td>
                            <div style="font-weight:600">{{ $project->title_en }}</div>
                            <div style="font-size:0.8rem;color:var(--text-muted)">{{ $project->title_ar }}</div>
                        </td>
                        <td><span class="badge badge-accent">{{ $project->category }}</span></td>
                        <td style="max-width:200px">
                            @foreach($project->tags_en_array ?? [] as $tag)
                                <span class="badge badge-accent" style="margin:2px">{{ $tag }}</span>
                            @endforeach
                        </td>
                        <td>
                            <div style="display:flex;align-items:center;gap:0.5rem">
                                @if($project->is_visible)
                                    <span class="badge badge-success">{{ __('admin_visible') }}</span>
                                @else
                                    <span class="badge" style="background:rgba(107,108,120,0.15);color:var(--text-muted)">{{ __('admin_hidden') }}</span>
                                @endif
                                <form method="POST" action="{{ route('admin.projects.toggle', $project) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $project->is_visible ? 'btn-outline' : 'btn-success' }}">
                                        {{ $project->is_visible ? __('admin_hide') : __('admin_show') }}
                                    </button>
                                </form>
                            </div>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-outline btn-sm">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    {{ __('admin_edit') }}
                                </a>
                                <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" onsubmit="return confirm('{{ __('admin_confirm_delete_project') }}')">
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
                        <td colspan="6" style="text-align:center;color:var(--text-muted);padding:3rem">
                            {{ __('admin_no_projects') }} <a href="{{ route('admin.projects.create') }}" style="color:var(--accent)">{{ __('admin_create_one') }}</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($projects, 'links') && $projects->hasPages())
        <div style="margin-top:1rem;padding-top:1rem;border-top:1px solid var(--border)">
            {{ $projects->links() }}
        </div>
    @endif
</div>
@endsection
