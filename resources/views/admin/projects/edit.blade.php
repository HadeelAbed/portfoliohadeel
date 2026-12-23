@extends('admin.layout')

@section('title', __('admin_edit') . ' ' . __('admin_projects'))

@section('content')
<div class="page-header">
    <h1>{{ __('admin_edit') }}: {{ $project->title_en }}</h1>
    <a href="{{ route('admin.projects.index') }}" class="btn btn-outline">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        {{ __('admin_back_to_list') }}
    </a>
</div>

<div class="card">
    <form method="POST" action="{{ route('admin.projects.update', $project) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-row">
            <div class="form-group">
                <label for="title_en">{{ __('admin_title_en') }}</label>
                <input type="text" id="title_en" name="title_en" class="form-control" value="{{ old('title_en', $project->title_en) }}" placeholder="Project title in English" required>
                @error('title_en')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="title_ar">{{ __('admin_title_ar') }}</label>
                <input type="text" id="title_ar" name="title_ar" class="form-control" value="{{ old('title_ar', $project->title_ar) }}" placeholder="عنوان المشروع بالعربية" dir="rtl" required>
                @error('title_ar')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="category">{{ __('admin_category') }}</label>
            <select id="category" name="category" class="form-control" required>
                <option value="" disabled>{{ __('admin_select_category') }}</option>
                <option value="programming" {{ old('category', $project->category) === 'programming' ? 'selected' : '' }}>{{ __('admin_programming') }}</option>
                <option value="design" {{ old('category', $project->category) === 'design' ? 'selected' : '' }}>{{ __('admin_design') }}</option>
            </select>
            @error('category')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="description_en">{{ __('admin_description_en') }}</label>
                <textarea id="description_en" name="description_en" class="form-control" placeholder="Project description in English" required>{{ old('description_en', $project->description_en) }}</textarea>
                @error('description_en')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description_ar">{{ __('admin_description_ar') }}</label>
                <textarea id="description_ar" name="description_ar" class="form-control" placeholder="وصف المشروع بالعربية" dir="rtl" required>{{ old('description_ar', $project->description_ar) }}</textarea>
                @error('description_ar')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="image">{{ __('admin_image') }}</label>
            @if($project->image)
                <div style="margin-bottom:0.75rem">
                    <img src="{{ \App\Support\Media::url($project->image) }}" alt="{{ __('admin_existing_image') }}" style="max-width:200px;border-radius:8px;border:1px solid var(--border)">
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
            <label for="images">{{ __('admin_gallery') }}</label>
            @if(!empty($project->images))
                <div style="display:flex;gap:0.75rem;flex-wrap:wrap;margin-bottom:0.75rem">
                    @foreach($project->images as $key => $image)
                        <div style="text-align:center">
                            <img src="{{ \App\Support\Media::url($image) }}" alt="Gallery {{ $loop->iteration }}" style="width:110px;height:80px;object-fit:cover;border-radius:8px;border:1px solid var(--border);display:block">
                            <label style="display:flex;align-items:center;gap:0.35rem;font-size:0.75rem;color:var(--text-secondary);margin-top:0.35rem;justify-content:center">
                                <input type="checkbox" name="remove_images[]" value="{{ $image }}"> {{ __('admin_delete') }}
                            </label>
                        </div>
                    @endforeach
                </div>
            @endif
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
                <input type="text" id="link" name="link" class="form-control" value="{{ old('link', $project->link) }}" placeholder="{{ __('admin_url_placeholder') }}">
                @error('link')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="github_link">{{ __('admin_github') }}</label>
                <input type="url" id="github_link" name="github_link" class="form-control" value="{{ old('github_link', $project->github_link) }}" placeholder="{{ __('admin_github_placeholder') }}">
                @error('github_link')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="pdf">{{ __('admin_pdf') }}</label>
            @if($project->pdf)
                <div style="margin-bottom:0.75rem;border:1px dashed var(--accent);border-radius:10px;padding:0.85rem 1rem;background:rgba(148,110,186,0.06)">
                    <div style="color:var(--text);font-weight:600;margin-bottom:0.35rem">&#10004; {{ __('admin_pdf_kept_note') }}</div>
                    <div style="font-size:0.8rem;color:var(--text-secondary);margin-bottom:0.5rem">
                        <a href="{{ asset('uploads/' . $project->pdf) }}" target="_blank" rel="noopener" style="color:var(--accent);font-weight:600">{{ __('admin_existing_pdf') }}</a>
                    </div>
                    <label style="display:flex;align-items:center;gap:0.5rem;font-size:0.85rem;color:var(--text-secondary)">
                        <input type="checkbox" name="remove_pdf" value="1"> {{ __('admin_remove_pdf') }}
                    </label>
                </div>
                <div style="font-size:0.8rem;color:var(--text-muted);margin-bottom:0.5rem">{{ __('admin_keep_pdf') }}</div>
            @else
                <div style="font-size:0.8rem;color:var(--text-muted);margin-bottom:0.5rem">{{ __('admin_pdf_hint') }}</div>
            @endif
            <input type="file" id="pdf" name="pdf" class="form-control" accept="application/pdf">
            @error('pdf')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="tags_en">{{ __('admin_tags') }} (EN)</label>
                <input type="text" id="tags_en" name="tags_en" class="form-control" value="{{ old('tags_en', $project->tags_en ?? '') }}" placeholder="Laravel, Vue, Tailwind (comma separated)">
                @error('tags_en')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="tags_ar">{{ __('admin_tags') }} (AR)</label>
                <input type="text" id="tags_ar" name="tags_ar" class="form-control" value="{{ old('tags_ar', $project->tags_ar ?? '') }}" placeholder="لارافيل, فيو, تايلويند (مفصولة بفاصلة)" dir="rtl">
                @error('tags_ar')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <div class="form-check">
                <input type="hidden" name="is_visible" value="0">
                <input type="checkbox" id="is_visible" name="is_visible" value="1" {{ old('is_visible', $project->is_visible) ? 'checked' : '' }}>
                <label for="is_visible">{{ __('admin_visible_on_site') }}</label>
            </div>
        </div>

        <div style="display:flex;gap:0.75rem;margin-top:1rem">
            <button type="submit" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                {{ __('admin_save') }}
            </button>
            <a href="{{ route('admin.projects.index') }}" class="btn btn-outline">{{ __('admin_cancel') }}</a>
        </div>
    </form>
</div>
@endsection
