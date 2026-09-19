@extends('admin.layout')

@section('title', __('admin_add_project'))

@section('content')
<div class="page-header">
    <h1>{{ __('admin_add_project') }}</h1>
    <a href="{{ route('admin.projects.index') }}" class="btn btn-outline">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        {{ __('admin_back_to_list') }}
    </a>
</div>

<div class="card">
    <form method="POST" action="{{ route('admin.projects.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-row">
            <div class="form-group">
                <label for="title_en">{{ __('admin_title_en') }}</label>
                <input type="text" id="title_en" name="title_en" class="form-control" value="{{ old('title_en') }}" placeholder="Project title in English" required>
                @error('title_en')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="title_ar">{{ __('admin_title_ar') }}</label>
                <input type="text" id="title_ar" name="title_ar" class="form-control" value="{{ old('title_ar') }}" placeholder="عنوان المشروع بالعربية" dir="rtl" required>
                @error('title_ar')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="category">{{ __('admin_category') }}</label>
            <select id="category" name="category" class="form-control" required>
                <option value="" disabled selected>{{ __('admin_select_category') }}</option>
                <option value="programming" {{ old('category') === 'programming' ? 'selected' : '' }}>{{ __('admin_programming') }}</option>
                <option value="design" {{ old('category') === 'design' ? 'selected' : '' }}>{{ __('admin_design') }}</option>
            </select>
            @error('category')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="description_en">{{ __('admin_description_en') }}</label>
                <textarea id="description_en" name="description_en" class="form-control" placeholder="Project description in English" required>{{ old('description_en') }}</textarea>
                @error('description_en')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description_ar">{{ __('admin_description_ar') }}</label>
                <textarea id="description_ar" name="description_ar" class="form-control" placeholder="وصف المشروع بالعربية" dir="rtl" required>{{ old('description_ar') }}</textarea>
                @error('description_ar')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="image">{{ __('admin_image') }}</label>
            <input type="file" id="image" name="image" class="form-control" accept="image/*">
            <div style="font-size:0.8rem;color:var(--text-muted);margin-top:0.35rem">{{ __('admin_optional') }}</div>
            @error('image')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="images">{{ __('admin_gallery') }}</label>
            <input type="file" id="images" name="images[]" class="form-control" accept="image/*" multiple>
            <div style="font-size:0.8rem;color:var(--text-muted);margin-top:0.35rem">{{ __('admin_select_gallery') }}</div>
            @error('images')
                <div class="error-text">{{ $message }}</div>
            @enderror
            @error('images.*')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="link">{{ __('admin_link') }}</label>
                <input type="text" id="link" name="link" class="form-control" value="{{ old('link') }}" placeholder="{{ __('admin_url_placeholder') }}">
                @error('link')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="github_link">{{ __('admin_github') }}</label>
                <input type="url" id="github_link" name="github_link" class="form-control" value="{{ old('github_link') }}" placeholder="{{ __('admin_github_placeholder') }}">
                @error('github_link')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="pdf">{{ __('admin_pdf') }}</label>
            <input type="file" id="pdf" name="pdf" class="form-control" accept="application/pdf">
            <div style="font-size:0.8rem;color:var(--text-muted);margin-top:0.35rem">{{ __('admin_pdf_hint') }}</div>
            @error('pdf')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="tags_en">{{ __('admin_tags') }} (EN)</label>
                <input type="text" id="tags_en" name="tags_en" class="form-control" value="{{ old('tags_en') }}" placeholder="Laravel, Vue, Tailwind (comma separated)">
                @error('tags_en')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="tags_ar">{{ __('admin_tags') }} (AR)</label>
                <input type="text" id="tags_ar" name="tags_ar" class="form-control" value="{{ old('tags_ar') }}" placeholder="لارافيل, فيو, تايلويند (مفصولة بفاصلة)" dir="rtl">
                @error('tags_ar')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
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
            <a href="{{ route('admin.projects.index') }}" class="btn btn-outline">{{ __('admin_cancel') }}</a>
        </div>
    </form>
</div>
@endsection
