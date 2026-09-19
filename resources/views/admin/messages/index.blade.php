@extends('admin.layout')

@section('title', __('admin_messages'))

@section('content')
<div class="page-header">
    <h1>{{ __('admin_messages') }}</h1>
</div>

<div class="card">
    @if($messages->count())
        <table class="table">
            <thead>
                <tr>
                    <th>{{ __('admin_name') }}</th>
                    <th>{{ __('admin_email') }}</th>
                    <th>{{ __('admin_subject') }}</th>
                    <th>{{ __('admin_message') }}</th>
                    <th>{{ __('admin_status') }}</th>
                    <th>{{ __('admin_date') }}</th>
                    <th>{{ __('admin_actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($messages as $message)
                    <tr>
                        <td>{{ $message->name }}</td>
                        <td>{{ $message->email }}</td>
                        <td>{{ $message->subject ?: '-' }}</td>
                        <td>{{ Str::limit($message->message, 50) }}</td>
                        <td>
                            @if($message->replied)
                                <span style="display:inline-block;padding:3px 10px;border-radius:999px;background:rgba(16,185,129,0.12);color:#10b981;font-size:12px;font-weight:600;">{{ __('admin_replied') }}</span>
                            @else
                                <span style="display:inline-block;padding:3px 10px;border-radius:999px;background:rgba(250,204,21,0.12);color:#d97706;font-size:12px;font-weight:600;">{{ __('admin_pending') }}</span>
                            @endif
                        </td>
                        <td>{{ $message->created_at->format('Y-m-d') }}</td>
                        <td>
                            <div style="display:flex;gap:0.5rem;">
                                <a href="{{ route('admin.messages.show', $message) }}" class="btn btn-sm btn-primary">{{ __('admin_view') }}</a>
                                <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('{{ __('admin_confirm_delete') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">{{ __('admin_delete') }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div style="text-align:center;padding:3rem;color:var(--text-secondary);">
            <p>{{ __('admin_no_messages') }}</p>
        </div>
    @endif
</div>
@endsection
