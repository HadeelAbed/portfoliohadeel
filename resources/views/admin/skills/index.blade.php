@extends('admin.layout')

@section('title', __('admin_skills'))

@section('content')
<div class="page-header">
    <h1>{{ __('admin_skills') }}</h1>
    <div class="page-header-actions">
        @include('admin._section-toggle', ['section' => 'skills'])
        <a href="{{ route('admin.skills.create') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            {{ __('admin_add_skill') }}
        </a>
    </div>
</div>

<div class="card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('admin_name') }}</th>
                    <th>{{ __('admin_category') }}</th>
                    <th>{{ __('admin_level') }}</th>
                    <th>{{ __('admin_percentage') }}</th>
                    <th>{{ __('admin_type') }}</th>
                    <th>{{ __('admin_status') }}</th>
                    <th>{{ __('admin_actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($skills as $skill)
                    <tr>
                        <td>{{ $skill->id }}</td>
                        <td>
                            <div style="font-weight:600">{{ $skill->name_en }}</div>
                            <div style="font-size:0.8rem;color:var(--text-muted)">{{ $skill->name_ar }}</div>
                        </td>
                        <td><span class="badge badge-accent">{{ $skill->category }}</span></td>
                        <td>{{ $skill->level }}</td>
                        <td>
                            <div style="display:flex;align-items:center;gap:0.5rem">
                                <div style="flex:1;max-width:100px;height:6px;background:var(--border);border-radius:3px;overflow:hidden">
                                    <div style="height:100%;width:{{ $skill->percentage }}%;background:var(--accent);border-radius:3px"></div>
                                </div>
                                <span style="font-size:0.8rem;color:var(--text-muted)">{{ $skill->percentage }}%</span>
                            </div>
                        </td>
                        <td>
                            @if($skill->is_soft)
                                <span class="badge badge-success">{{ __('admin_soft_skill') }}</span>
                            @else
                                <span class="badge badge-accent">{{ __('admin_technical') }}</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex;align-items:center;gap:0.5rem">
                                @if($skill->is_visible)
                                    <span class="badge badge-success">{{ __('admin_visible') }}</span>
                                @else
                                    <span class="badge" style="background:rgba(107,108,120,0.15);color:var(--text-muted)">{{ __('admin_hidden') }}</span>
                                @endif
                                <form method="POST" action="{{ route('admin.skills.toggle', $skill) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $skill->is_visible ? 'btn-outline' : 'btn-success' }}">
                                        {{ $skill->is_visible ? __('admin_hide') : __('admin_show') }}
                                    </button>
                                </form>
                            </div>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.skills.edit', $skill) }}" class="btn btn-outline btn-sm">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    {{ __('admin_edit') }}
                                </a>
                                <form method="POST" action="{{ route('admin.skills.destroy', $skill) }}" onsubmit="return confirm('{{ __('admin_confirm_delete') }}')">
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
                        <td colspan="8" style="text-align:center;color:var(--text-muted);padding:3rem">
                            {{ __('admin_no_skills') }} <a href="{{ route('admin.skills.create') }}" style="color:var(--accent)">{{ __('admin_create_one') }}</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($skills, 'links') && $skills->hasPages())
        <div style="margin-top:1rem;padding-top:1rem;border-top:1px solid var(--border)">
            {{ $skills->links() }}
        </div>
    @endif
</div>
@endsection
