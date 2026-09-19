<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Models\Setting;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    public function index()
    {
        $careers = Career::orderBy('order')->get();
        $sectionVisible = Setting::sectionVisibility();
        return view('admin.careers.index', compact('careers', 'sectionVisible'));
    }

    public function create()
    {
        return view('admin.careers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'date_ar' => 'required',
            'date_en' => 'required',
            'role_ar' => 'required',
            'role_en' => 'required',
            'company_ar' => 'required',
            'company_en' => 'required',
            'description_ar' => 'required',
            'description_en' => 'required',
        ]);

        $data = $request->all();
        $data['is_visible'] = $request->boolean('is_visible', true);
        Career::create($data);
        return redirect()->route('admin.careers.index')->with('success', __('admin_flash_added'));
    }

    public function edit(Career $career)
    {
        return view('admin.careers.edit', compact('career'));
    }

    public function update(Request $request, Career $career)
    {
        $request->validate([
            'date_ar' => 'required',
            'date_en' => 'required',
            'role_ar' => 'required',
            'role_en' => 'required',
            'company_ar' => 'required',
            'company_en' => 'required',
            'description_ar' => 'required',
            'description_en' => 'required',
        ]);

        $data = $request->all();
        $data['is_visible'] = $request->boolean('is_visible', true);
        $career->update($data);
        return redirect()->route('admin.careers.index')->with('success', __('admin_flash_updated'));
    }

    public function destroy(Career $career)
    {
        $career->delete();
        return redirect()->route('admin.careers.index')->with('success', __('admin_flash_deleted'));
    }

    public function toggle(Career $career)
    {
        $career->update(['is_visible' => ! $career->is_visible]);
        return back()->with('success', __('admin_flash_visibility_changed'));
    }
}
