@extends('admin.layout')

@section('title', __('admin_add_certificate'))

@section('content')
<div class="page-header">
    <h1>{{ __('admin_add_certificate') }}</h1>
    <a href="{{ route('admin.certificates.index') }}" class="btn btn-outline">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        {{ __('admin_back_to_list') }}
    </a>
</div>

<div class="card">
    <form method="POST" action="{{ route('admin.certificates.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-row">
            <div class="form-group">
                <label for="title_en">{{ __('admin_title_en') }}</label>
                <input type="text" id="title_en" name="title_en" class="form-control" value="{{ old('title_en') }}" placeholder="Certificate or course title in English" required>
                @error('title_en')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="title_ar">{{ __('admin_title_ar') }}</label>
                <input type="text" id="title_ar" name="title_ar" class="form-control" value="{{ old('title_ar') }}" placeholder="اسم الشهادة أو الدورة بالعربية" dir="rtl" required>
                @error('title_ar')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="date_en">{{ __('admin_date_en') }}</label>
                <input type="text" id="date_en" name="date_en" class="form-control" value="{{ old('date_en') }}" placeholder="e.g. 2025">
                @error('date_en')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="date_ar">{{ __('admin_date_ar') }}</label>
                <input type="text" id="date_ar" name="date_ar" class="form-control" value="{{ old('date_ar') }}" placeholder="مثال: 2025" dir="rtl">
                @error('date_ar')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="image">{{ __('admin_image') }}</label>
            <input type="file" id="image" name="image" class="form-control" accept="image/*">
            <div style="font-size:0.8rem;color:var(--text-muted);margin-top:0.35rem">{{ __('admin_certificate_image_hint') }}</div>
            @error('image')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <div class="form-check">
                <input type="hidden" name="is_visible" value="0">
                <input type="checkbox" id="is_visible" name="is_visible" value="1" {{ old('is_visible', true) ? 'checked' : '' }}>
                <label for="is_visible">{{ __('admin_visible_on_site') }}</label>
            </div>
        </div>

        <div style="display:flex;gap:0.75rem;margin-top:1rem">
            <button type="submit" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                {{ __('admin_create') }}
            </button>
            <a href="{{ route('admin.certificates.index') }}" class="btn btn-outline">{{ __('admin_cancel') }}</a>
        </div>
    </form>
</div>
@endsection