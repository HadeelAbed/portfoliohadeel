@extends('admin.layout')

@section('title', __('admin_edit') . ' ' . __('admin_testimonials'))

@section('content')
<div class="page-header">
    <h1>{{ __('admin_edit') }}: {{ $testimonial->name_en ?? $testimonial->name }}</h1>
    <a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        {{ __('admin_back_to_list') }}
    </a>
</div>

<div class="card">
    <form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}">
        @csrf
        @method('PUT')

        <div class="form-row">
            <div class="form-group">
                <label for="text_en">{{ __('admin_text_en') }}</label>
                <textarea id="text_en" name="text_en" class="form-control" placeholder="Testimonial text in English" required>{{ old('text_en', $testimonial->text_en ?? $testimonial->text) }}</textarea>
                @error('text_en')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="text_ar">{{ __('admin_text_ar') }}</label>
                <textarea id="text_ar" name="text_ar" class="form-control" placeholder="نص التوصية بالعربية" dir="rtl" required>{{ old('text_ar', $testimonial->text_ar ?? '') }}</textarea>
                @error('text_ar')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="name_en">{{ __('admin_name_en') }}</label>
                <input type="text" id="name_en" name="name_en" class="form-control" value="{{ old('name_en', $testimonial->name_en ?? $testimonial->name) }}" placeholder="Person name in English" required>
                @error('name_en')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="name_ar">{{ __('admin_name_ar') }}</label>
                <input type="text" id="name_ar" name="name_ar" class="form-control" value="{{ old('name_ar', $testimonial->name_ar ?? '') }}" placeholder="اسم الشخص بالعربية" dir="rtl" required>
                @error('name_ar')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="role_en">{{ __('admin_role_en') }}</label>
                <input type="text" id="role_en" name="role_en" class="form-control" value="{{ old('role_en', $testimonial->role_en ?? $testimonial->role) }}" placeholder="e.g. CEO, Manager" required>
                @error('role_en')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="role_ar">{{ __('admin_role_ar') }}</label>
                <input type="text" id="role_ar" name="role_ar" class="form-control" value="{{ old('role_ar', $testimonial->role_ar ?? '') }}" placeholder="مثال: مدير تنفيذي, مدير" dir="rtl" required>
                @error('role_ar')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <div class="form-check">
                <input type="hidden" name="is_visible" value="0">
                <input type="checkbox" id="is_visible" name="is_visible" value="1" {{ old('is_visible', $testimonial->is_visible) ? 'checked' : '' }}>
                <label for="is_visible">{{ __('admin_visible_on_site') }}</label>
            </div>
        </div>

        <div style="display:flex;gap:0.75rem;margin-top:1rem">
            <button type="submit" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                {{ __('admin_save') }}
            </button>
            <a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline">{{ __('admin_cancel') }}</a>
        </div>
    </form>
</div>
@endsection