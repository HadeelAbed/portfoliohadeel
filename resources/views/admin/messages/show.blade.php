@extends('admin.layout')

@section('title', __('admin_message_details'))

@section('content')
<div class="page-header">
    <h1>{{ __('admin_message_details') }}</h1>
    <a href="{{ route('admin.messages.index') }}" class="btn btn-outline">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        {{ __('admin_back_to_list') }}
    </a>
</div>

@if(session('success'))
    <div style="padding:12px 20px;border-radius:12px;background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.3);color:#10b981;margin-bottom:20px;font-size:14px;font-weight:600;">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div style="padding:12px 20px;border-radius:12px;background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);color:#ef4444;margin-bottom:20px;font-size:14px;font-weight:600;">
        {{ $errors->first() }}
    </div>
@endif

<div class="card">
    <div style="display:grid;gap:1rem;">
        <div>
            <strong>{{ __('admin_name') }}:</strong>
            <p>{{ $message->name }}</p>
        </div>
        <div>
            <strong>{{ __('admin_email') }}:</strong>
            <p><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></p>
        </div>
        <div>
            <strong>{{ __('admin_subject') }}:</strong>
            <p>{{ $message->subject ?: '-' }}</p>
        </div>
        <div>
            <strong>{{ __('admin_message') }}:</strong>
            <p style="white-space:pre-wrap;">{{ $message->message }}</p>
        </div>
        <div>
            <strong>{{ __('admin_date') }}:</strong>
            <p>{{ $message->created_at->format('Y-m-d H:i') }}</p>
        </div>
    </div>

    <div style="display:flex;gap:0.75rem;margin-top:2rem;">
        <a href="mailto:{{ $message->email }}?subject=Re: {{ $message->subject }}" class="btn btn-outline">{{ __('admin_email_client') }}</a>
        <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('{{ __('admin_confirm_delete') }}')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">{{ __('admin_delete') }}</button>
        </form>
    </div>
</div>

<div class="card" style="margin-top:2rem;">
    <h2 style="margin:0 0 1rem;font-size:1.15rem;">{{ __('admin_reply_from_site') }}</h2>

    @if($message->replied)
        <div style="padding:12px 20px;border-radius:12px;background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.3);color:#10b981;font-size:14px;font-weight:600;">
            ✅ {{ __('admin_already_replied') }}
        </div>
    @else
        <form method="POST" action="{{ route('admin.messages.reply', $message) }}">
            @csrf
            <div style="display:grid;gap:0.75rem;">
                <textarea name="reply_message" rows="6" required placeholder="{{ __('admin_reply_placeholder') }}" style="width:100%;padding:12px 14px;border:1px solid var(--border,#d1d5db);border-radius:10px;font-size:14px;font-family:inherit;resize:vertical;background:#fff;color:#1f2937;box-sizing:border-box;">{{ old('reply_message') }}</textarea>
                <div style="display:flex;gap:0.75rem;align-items:center;">
                    <button type="submit" class="btn btn-primary">{{ __('admin_send_reply') }}</button>
                    <span style="font-size:13px;color:var(--text-secondary,#6b7280);">{{ __('admin_sent_to') }} {{ $message->email }}</span>
                </div>
            </div>
        </form>
    @endif
</div>
@endsection
