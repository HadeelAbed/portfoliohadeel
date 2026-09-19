@extends('admin.layout')

@section('title', __('admin_testimonials'))

@section('content')
<div class="page-header">
    <h1>{{ __('admin_testimonials') }}</h1>
    <div class="page-header-actions">
        @include('admin._section-toggle', ['section' => 'testimonials'])
        <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            {{ __('admin_add_testimonial') }}
        </a>
    </div>
</div>

<div class="card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('admin_text') }}</th>
                    <th>{{ __('admin_name') }}</th>
                    <th>{{ __('admin_role') }}</th>
                    <th>{{ __('admin_status') }}</th>
                    <th>{{ __('admin_actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($testimonials as $testimonial)
                    <tr>
                        <td>{{ $testimonial->id }}</td>
                        <td style="max-width:300px">
                            <div style="font-size:0.85rem;font-style:italic;color:var(--text-secondary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">"{{ Str::limit($testimonial->text_en ?? $testimonial->text, 80) }}"</div>
                            <div style="font-size:0.8rem;color:var(--text-muted);font-style:italic;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ Str::limit($testimonial->text_ar ?? '', 60) }}</div>
                        </td>
                        <td>
                            <div style="font-weight:600">{{ $testimonial->name_en ?? $testimonial->name }}</div>
                            <div style="font-size:0.8rem;color:var(--text-muted)">{{ $testimonial->name_ar ?? '' }}</div>
                        </td>
                        <td>
                            <div>{{ $testimonial->role_en ?? $testimonial->role }}</div>
                            <div style="font-size:0.8rem;color:var(--text-muted)">{{ $testimonial->role_ar ?? '' }}</div>
                        </td>
                        <td>
                            <div style="display:flex;align-items:center;gap:0.5rem">
                                @if($testimonial->is_visible)
                                    <span class="badge badge-success">{{ __('admin_visible') }}</span>
                                @else
                                    <span class="badge" style="background:rgba(107,108,120,0.15);color:var(--text-muted)">{{ __('admin_hidden') }}</span>
                                @endif
                                <form method="POST" action="{{ route('admin.testimonials.toggle', $testimonial) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $testimonial->is_visible ? 'btn-outline' : 'btn-success' }}">
                                        {{ $testimonial->is_visible ? __('admin_hide') : __('admin_show') }}
                                    </button>
                                </form>
                            </div>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="btn btn-outline btn-sm">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    {{ __('admin_edit') }}
                                </a>
                                <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" onsubmit="return confirm('{{ __('admin_confirm_delete') }}')">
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
                            {{ __('admin_no_testimonials') }} <a href="{{ route('admin.testimonials.create') }}" style="color:var(--accent)">{{ __('admin_create_one') }}</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($testimonials, 'links') && $testimonials->hasPages())
        <div style="margin-top:1rem;padding-top:1rem;border-top:1px solid var(--border)">
            {{ $testimonials->links() }}
        </div>
    @endif
</div>
@endsection