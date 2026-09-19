<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use App\Models\Setting;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index()
    {
        $skills = Skill::latest()->get();
        $sectionVisible = Setting::sectionVisibility();
        return view('admin.skills.index', compact('skills', 'sectionVisible'));
    }

    public function create()
    {
        return view('admin.skills.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_ar' => 'required',
            'name_en' => 'required',
            'icon' => 'nullable',
            'category' => 'required|in:programming,design,soft',
            'percentage' => 'required|integer|min:0|max:100',
            'is_soft' => 'nullable',
        ]);

        $data = $request->except('is_soft');
        $data['is_soft'] = $request->boolean('is_soft');
        $data['is_visible'] = $request->boolean('is_visible', true);
        $data['level'] = $request->percentage;

        Skill::create($data);
        return redirect()->route('admin.skills.index')->with('success', __('admin_flash_added'));
    }

    public function edit(Skill $skill)
    {
        return view('admin.skills.edit', compact('skill'));
    }

    public function update(Request $request, Skill $skill)
    {
        $request->validate([
            'name_ar' => 'required',
            'name_en' => 'required',
            'icon' => 'nullable',
            'category' => 'required|in:programming,design,soft',
            'percentage' => 'required|integer|min:0|max:100',
            'is_soft' => 'nullable',
        ]);

        $data = $request->except('is_soft');
        $data['is_soft'] = $request->boolean('is_soft');
        $data['is_visible'] = $request->boolean('is_visible', true);
        $data['level'] = $request->percentage;

        $skill->update($data);
        return redirect()->route('admin.skills.index')->with('success', __('admin_flash_updated'));
    }

    public function destroy(Skill $skill)
    {
        $skill->delete();
        return redirect()->route('admin.skills.index')->with('success', __('admin_flash_deleted'));
    }

    public function toggle(Skill $skill)
    {
        $skill->update(['is_visible' => ! $skill->is_visible]);
        return back()->with('success', __('admin_flash_visibility_changed'));
    }
}
