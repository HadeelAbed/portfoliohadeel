<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Setting;
use App\Support\ImageUploadOptimizer;
use App\Support\MediaData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->get();
        $sectionVisible = Setting::sectionVisibility();
        $designVisible = Setting::bool('section_projects_design_visible', true);
        $programmingVisible = Setting::bool('section_projects_programming_visible', true);
        return view('admin.projects.index', compact('projects', 'sectionVisible', 'designVisible', 'programmingVisible'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'category' => 'required|in:programming,design',
            'description_ar' => 'required',
            'description_en' => 'required',
            'image' => 'nullable|image|max:5120',
            'images.*' => 'nullable|image|max:5120',
            'pdf' => 'nullable|file|mimes:pdf|max:10240',
            'link' => 'nullable|string|max:255',
            'github_link' => 'nullable|url|max:255',
            'tags_ar' => 'nullable|string|max:255',
            'tags_en' => 'nullable|string|max:255',
        ]);

        $data = $request->except('image', 'images', 'pdf');
        if ($request->filled('link')) {
            $data['link'] = trim($request->input('link'));
            if (! preg_match('~^[a-z][a-z0-9+.-]*://~i', $data['link'])) {
                $data['link'] = 'https://'.$data['link'];
            }
        }
        if ($request->hasFile('image')) {
            $data['image'] = ImageUploadOptimizer::store($request->file('image'), 'projects');
        }
        if ($request->hasFile('pdf')) {
            $data['pdf'] = $request->file('pdf')->store('projects', 'public');
        }

        $gallery = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                if ($file) {
                    $gallery[] = ImageUploadOptimizer::store($file, 'projects');
                }
            }
        }
        $data['images'] = $gallery;
        $data['is_visible'] = $request->boolean('is_visible', true);

        Project::create($data);
        return redirect()->route('admin.projects.index')->with('success', __('admin_flash_added'));
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'category' => 'required|in:programming,design',
            'description_ar' => 'required',
            'description_en' => 'required',
            'image' => 'nullable|image|max:5120',
            'images.*' => 'nullable|image|max:5120',
            'pdf' => 'nullable|file|mimes:pdf|max:10240',
            'link' => 'nullable',
            'github_link' => 'nullable',
            'tags_ar' => 'nullable',
            'tags_en' => 'nullable',
        ]);

        $data = $request->except('image', 'images', 'remove_image', 'remove_images', 'pdf', 'remove_pdf');

        if ($request->hasFile('image')) {
            $newImage = ImageUploadOptimizer::store($request->file('image'), 'projects');
            if ($project->image && $project->image !== $newImage) {
                Storage::disk('public')->delete($project->image);
                MediaData::forget($project->image);
            }
            $data['image'] = $newImage;
        } elseif ($request->boolean('remove_image')) {
            if ($project->image) {
                Storage::disk('public')->delete($project->image);
                MediaData::forget($project->image);
            }
            $data['image'] = null;
        }

        if ($request->hasFile('pdf')) {
            $newPdf = $request->file('pdf')->store('projects', 'public');
            if ($project->pdf && $project->pdf !== $newPdf) {
                Storage::disk('public')->delete($project->pdf);
            }
            $data['pdf'] = $newPdf;
        } elseif ($request->boolean('remove_pdf')) {
            if ($project->pdf) {
                Storage::disk('public')->delete($project->pdf);
            }
            $data['pdf'] = null;
        }

        $gallery = $project->images ?? [];
        if ($request->has('remove_images')) {
            $remove = (array) $request->input('remove_images');
            Storage::disk('public')->delete($remove);
            MediaData::forget($remove);
            $gallery = array_values(array_filter($gallery, fn($img) => !in_array($img, $remove)));
        }
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                if ($file) {
                    $gallery[] = ImageUploadOptimizer::store($file, 'projects');
                }
            }
        }
        $data['images'] = $gallery;
        $data['is_visible'] = $request->boolean('is_visible', true);

        if ($request->filled('link')) {
            $data['link'] = trim($request->input('link'));
            if (! preg_match('~^[a-z][a-z0-9+.-]*://~i', $data['link'])) {
                $data['link'] = 'https://'.$data['link'];
            }
        }

        $project->update($data);
        return redirect()->route('admin.projects.index')->with('success', __('admin_flash_updated'));
    }

    public function destroy(Project $project)
    {
        if ($project->image) {
            Storage::disk('public')->delete($project->image);
            MediaData::forget($project->image);
        }
        foreach ($project->images ?? [] as $img) {
            Storage::disk('public')->delete($img);
            MediaData::forget($img);
        }
        if ($project->pdf) {
            Storage::disk('public')->delete($project->pdf);
        }
        $project->delete();
        return redirect()->route('admin.projects.index')->with('success', __('admin_flash_deleted'));
    }

    public function toggle(Project $project)
    {
        $project->update(['is_visible' => ! $project->is_visible]);
        return back()->with('success', __('admin_flash_visibility_changed'));
    }
}
