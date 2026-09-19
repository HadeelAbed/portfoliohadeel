@extends('admin.layout')

@section('title', __('admin_add_education'))

@section('content')
<div class="page-header">
    <h1>{{ __('admin_add_education') }}</h1>
    <a href="{{ route('admin.educations.index') }}" class="btn btn-outline">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        {{ __('admin_back_to_list') }}
    </a>
</div>

<div class="card">
    <form method="POST" action="{{ route('admin.educations.store') }}">
        @csrf

        <div class="form-row">
            <div class="form-group">
                <label for="title_en">{{ __('admin_title_en') }}</label>
                <input type="text" id="title_en" name="title_en" class="form-control" value="{{ old('title_en') }}" placeholder="Degree or title in English" required>
                @error('title_en')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="title_ar">{{ __('admin_title_ar') }}</label>
                <input type="text" id="title_ar" name="title_ar" class="form-control" value="{{ old('title_ar') }}" placeholder="الدرجة العلمية بالعربية" dir="rtl" required>
                @error('title_ar')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="school_en">{{ __('admin_school_en') }}</label>
                <input type="text" id="school_en" name="school_en" class="form-control" value="{{ old('school_en') }}" placeholder="School name in English" required>
                @error('school_en')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="school_ar">{{ __('admin_school_ar') }}</label>
                <input type="text" id="school_ar" name="school_ar" class="form-control" value="{{ old('school_ar') }}" placeholder="اسم المدرسة بالعربية" dir="rtl" required>
                @error('school_ar')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="year_en">{{ __('admin_year_en') }}</label>
                <input type="text" id="year_en" name="year_en" class="form-control" value="{{ old('year_en') }}" placeholder="e.g. 2020 - 2024" required>
                @error('year_en')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="year_ar">{{ __('admin_year_ar') }}</label>
                <input type="text" id="year_ar" name="year_ar" class="form-control" value="{{ old('year_ar') }}" placeholder="مثال: 2020 - 2024" dir="rtl" required>
                @error('year_ar')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="badge_en">{{ __('admin_badge_en') }}</label>
                <input type="text" id="badge_en" name="badge_en" class="form-control" value="{{ old('badge_en') }}" placeholder="e.g. Bachelor, Diploma" required>
                @error('badge_en')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="badge_ar">{{ __('admin_badge_ar') }}</label>
                <input type="text" id="badge_ar" name="badge_ar" class="form-control" value="{{ old('badge_ar') }}" placeholder="مثال: بكالوريوس, دبلوم" dir="rtl" required>
                @error('badge_ar')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="badge_color">{{ __('admin_badge_color') }}</label>
            <select id="badge_color" name="badge_color" class="form-control" required>
                <option value="" disabled selected>{{ __('admin_select_badge_color') }}</option>
                <option value="green" {{ old('badge_color') === 'green' ? 'selected' : '' }}>{{ __('admin_green') }}</option>
                <option value="purple" {{ old('badge_color') === 'purple' ? 'selected' : '' }}>{{ __('admin_purple') }}</option>
            </select>
            @error('badge_color')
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
            <a href="{{ route('admin.educations.index') }}" class="btn btn-outline">{{ __('admin_cancel') }}</a>
        </div>
    </form>
</div>
@endsection