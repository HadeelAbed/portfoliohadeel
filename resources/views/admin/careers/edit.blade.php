@extends('admin.layout')

@section('title', __('admin_edit') . ' ' . __('admin_careers'))

@section('content')
<div class="page-header">
    <h1>{{ __('admin_edit') }}: {{ $career->role_en }}</h1>
    <a href="{{ route('admin.careers.index') }}" class="btn btn-outline">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        {{ __('admin_back_to_list') }}
    </a>
</div>

<div class="card">
    <form method="POST" action="{{ route('admin.careers.update', $career) }}">
        @csrf
        @method('PUT')

        <div class="form-row">
            <div class="form-group">
                <label for="role_en">{{ __('admin_role_en') }}</label>
                <input type="text" id="role_en" name="role_en" class="form-control" value="{{ old('role_en', $career->role_en) }}" placeholder="Job role in English" required>
                @error('role_en')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="role_ar">{{ __('admin_role_ar') }}</label>
                <input type="text" id="role_ar" name="role_ar" class="form-control" value="{{ old('role_ar', $career->role_ar) }}" placeholder="الدور الوظيفي بالعربية" dir="rtl" required>
                @error('role_ar')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="company_en">{{ __('admin_company_en') }}</label>
                <input type="text" id="company_en" name="company_en" class="form-control" value="{{ old('company_en', $career->company_en) }}" placeholder="Company name in English" required>
                @error('company_en')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="company_ar">{{ __('admin_company_ar') }}</label>
                <input type="text" id="company_ar" name="company_ar" class="form-control" value="{{ old('company_ar', $career->company_ar) }}" placeholder="اسم الشركة بالعربية" dir="rtl" required>
                @error('company_ar')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="date_en">{{ __('admin_date_en') }}</label>
                <input type="text" id="date_en" name="date_en" class="form-control" value="{{ old('date_en', $career->date_en) }}" placeholder="e.g. Jan 2022 - Present" required>
                @error('date_en')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="date_ar">{{ __('admin_date_ar') }}</label>
                <input type="text" id="date_ar" name="date_ar" class="form-control" value="{{ old('date_ar', $career->date_ar) }}" placeholder="مثال: يناير 2022 - الحالي" dir="rtl" required>
                @error('date_ar')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="description_en">{{ __('admin_description_en') }}</label>
                <textarea id="description_en" name="description_en" class="form-control" placeholder="Job description in English" required>{{ old('description_en', $career->description_en) }}</textarea>
                @error('description_en')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description_ar">{{ __('admin_description_ar') }}</label>
                <textarea id="description_ar" name="description_ar" class="form-control" placeholder="وصف الوظيفة بالعربية" dir="rtl" required>{{ old('description_ar', $career->description_ar) }}</textarea>
                @error('description_ar')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <div class="form-check">
                <input type="hidden" name="is_visible" value="0">
                <input type="checkbox" id="is_visible" name="is_visible" value="1" {{ old('is_visible', $career->is_visible) ? 'checked' : '' }}>
                <label for="is_visible">{{ __('admin_visible_on_site') }}</label>
            </div>
        </div>

        <div style="display:flex;gap:0.75rem;margin-top:1rem">
            <button type="submit" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                {{ __('admin_save') }}
            </button>
            <a href="{{ route('admin.careers.index') }}" class="btn btn-outline">{{ __('admin_cancel') }}</a>
        </div>
    </form>
</div>
@endsection