@extends('admin.layout')

@section('title', __('admin_edit') . ' ' . __('admin_skills'))

@section('content')
<div class="page-header">
    <h1>{{ __('admin_edit') }}: {{ $skill->name_en }}</h1>
    <a href="{{ route('admin.skills.index') }}" class="btn btn-outline">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        {{ __('admin_back_to_list') }}
    </a>
</div>

<div class="card">
    <form method="POST" action="{{ route('admin.skills.update', $skill) }}">
        @csrf
        @method('PUT')

        <div class="form-row">
            <div class="form-group">
                <label for="name_en">{{ __('admin_name_en') }}</label>
                <input type="text" id="name_en" name="name_en" class="form-control" value="{{ old('name_en', $skill->name_en) }}" required>
                @error('name_en')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="name_ar">{{ __('admin_name_ar') }}</label>
                <input type="text" id="name_ar" name="name_ar" class="form-control" value="{{ old('name_ar', $skill->name_ar) }}" dir="rtl" required>
                @error('name_ar')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="icon">{{ __('admin_icon') }}</label>
                <input type="text" id="icon" name="icon" class="form-control" value="{{ old('icon', $skill->icon) }}">
                @error('icon')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="category">{{ __('admin_category') }}</label>
                <select id="category" name="category" class="form-control" required>
                    <option value="programming" {{ old('category', $skill->category) === 'programming' ? 'selected' : '' }}>{{ __('admin_programming') }}</option>
                    <option value="design" {{ old('category', $skill->category) === 'design' ? 'selected' : '' }}>{{ __('admin_design') }}</option>
                    <option value="soft" {{ old('category', $skill->category) === 'soft' ? 'selected' : '' }}>{{ __('admin_soft_skill') }}</option>
                </select>
                @error('category')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="percentage">{{ __('admin_percentage') }}</label>
                <input type="number" id="percentage" name="percentage" class="form-control" value="{{ old('percentage', $skill->percentage) }}" min="0" max="100" required>
                @error('percentage')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <div class="form-check" style="margin-top: 2rem;">
                    <input type="checkbox" id="is_soft" name="is_soft" value="1" {{ old('is_soft', $skill->is_soft) ? 'checked' : '' }}>
                    <label for="is_soft">{{ __('admin_is_soft') }}</label>
                </div>
            </div>
        </div>

        <div class="form-group">
            <div class="form-check">
                <input type="hidden" name="is_visible" value="0">
                <input type="checkbox" id="is_visible" name="is_visible" value="1" {{ old('is_visible', $skill->is_visible) ? 'checked' : '' }}>
                <label for="is_visible">{{ __('admin_visible_on_site') }}</label>
            </div>
        </div>

        <div style="display:flex;gap:0.75rem;margin-top:1rem">
            <button type="submit" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                {{ __('admin_save') }}
            </button>
            <a href="{{ route('admin.skills.index') }}" class="btn btn-outline">{{ __('admin_cancel') }}</a>
        </div>
    </form>
</div>
@endsection
