<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use App\Models\Setting;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function index()
    {
        $educations = Education::orderBy('order')->get();
        $sectionVisible = Setting::sectionVisibility();
        return view('admin.educations.index', compact('educations', 'sectionVisible'));
    }

    public function create()
    {
        return view('admin.educations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title_ar' => 'required',
            'title_en' => 'required',
            'school_ar' => 'required',
            'school_en' => 'required',
            'year_ar' => 'required',
            'year_en' => 'required',
            'badge_ar' => 'nullable',
            'badge_en' => 'nullable',
            'badge_color' => 'nullable',
        ]);

        $data = $request->all();
        $data['is_visible'] = $request->boolean('is_visible', true);
        Education::create($data);
        return redirect()->route('admin.educations.index')->with('success', __('admin_flash_added'));
    }

    public function edit(Education $education)
    {
        return view('admin.educations.edit', compact('education'));
    }

    public function update(Request $request, Education $education)
    {
        $request->validate([
            'title_ar' => 'required',
            'title_en' => 'required',
            'school_ar' => 'required',
            'school_en' => 'required',
            'year_ar' => 'required',
            'year_en' => 'required',
            'badge_ar' => 'nullable',
            'badge_en' => 'nullable',
            'badge_color' => 'nullable',
        ]);

        $data = $request->all();
        $data['is_visible'] = $request->boolean('is_visible', true);
        $education->update($data);
        return redirect()->route('admin.educations.index')->with('success', __('admin_flash_updated'));
    }

    public function destroy(Education $education)
    {
        $education->delete();
        return redirect()->route('admin.educations.index')->with('success', __('admin_flash_deleted'));
    }

    public function toggle(Education $education)
    {
        $education->update(['is_visible' => ! $education->is_visible]);
        return back()->with('success', __('admin_flash_visibility_changed'));
    }
}
