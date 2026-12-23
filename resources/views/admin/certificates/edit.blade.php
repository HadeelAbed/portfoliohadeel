@extends('admin.layout')

@section('title', __('admin_edit') . ' ' . __('admin_certificates'))

@section('content')
<div class="page-header">
    <h1>{{ __('admin_edit') }}: {{ $certificate->title_en ?? $certificate->title }}</h1>
    <a href="{{ route('admin.certificates.index') }}" class="btn btn-outline">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        {{ __('admin_back_to_list') }}
    </a>
</div>

<div class="card">
    <form method="POST" action="{{ route('admin.certificates.update', $certificate) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-row">
            <div class="form-group">
                <label for="title_en">{{ __('admin_title_en') }}</label>
                <input type="text" id="title_en" name="title_en" class="form-control" value="{{ old('title_en', $certificate->title_en ?? $certificate->title) }}" placeholder="Certificate or course title in English" required>
                @error('title_en')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="title_ar">{{ __('admin_title_ar') }}</label>
                <input type="text" id="title_ar" name="title_ar" class="form-control" value="{{ old('title_ar', $certificate->title_ar ?? '') }}" placeholder="اسم الشهادة أو الدورة بالعربية" dir="rtl" required>
                @error('title_ar')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="date_en">{{ __('admin_date_en') }}</label>
                <input type="text" id="date_en" name="date_en" class="form-control" value="{{ old('date_en', $certificate->date_en ?? $certificate->date) }}" placeholder="e.g. 2025">
                @error('date_en')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="date_ar">{{ __('admin_date_ar') }}</label>
                <input type="text" id="date_ar" name="date_ar" class="form-control" value="{{ old('date_ar', $certificate->date_ar ?? '') }}" placeholder="مثال: 2025" dir="rtl">
                @error('date_ar')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="image">{{ __('admin_image') }}</label>
            @if($certificate->image)
                <div style="margin-bottom:0.75rem">
                    <img src="{{ \App\Support\Media::url($certificate->image) }}" alt="{{ __('admin_existing_image') }}" style="max-width:220px;border-radius:8px;border:1px solid var(--border)">
                </div>
                <label style="display:flex;align-items:center;gap:0.5rem;font-size:0.85rem;color:var(--text-secondary);margin-bottom:0.5rem">
                    <input type="checkbox" name="remove_image" value="1"> {{ __('admin_remove_image') }}
                </label>
            @endif
            <input type="file" id="image" name="image" class="form-control" accept="image/*">
            <div style="font-size:0.8rem;color:var(--text-muted);margin-top:0.35rem">{{ __('admin_keep_image') }}</div>
            @error('image')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <div class="form-check">
                <input type="hidden" name="is_visible" value="0">
                <input type="checkbox" id="is_visible" name="is_visible" value="1" {{ old('is_visible', $certificate->is_visible) ? 'checked' : '' }}>
                <label for="is_visible">{{ __('admin_visible_on_site') }}</label>
            </div>
        </div>

        <div style="display:flex;gap:0.75rem;margin-top:1rem">
            <button type="submit" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                {{ __('admin_save') }}
            </button>
            <a href="{{ route('admin.certificates.index') }}" class="btn btn-outline">{{ __('admin_cancel') }}</a>
        </div>
    </form>
</div>
@endsection