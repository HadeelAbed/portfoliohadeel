<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Models\Setting;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::orderBy('order')->get();
        $sectionVisible = Setting::sectionVisibility();
        return view('admin.testimonials.index', compact('testimonials', 'sectionVisible'));
    }

    public function create()
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'text_ar' => 'required',
            'text_en' => 'required',
            'name_ar' => 'required',
            'name_en' => 'required',
            'role_ar' => 'required',
            'role_en' => 'required',
        ]);

        $data = $request->all();
        $data['is_visible'] = $request->boolean('is_visible', true);
        Testimonial::create($data);
        return redirect()->route('admin.testimonials.index')->with('success', __('admin_flash_added'));
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $request->validate([
            'text_ar' => 'required',
            'text_en' => 'required',
            'name_ar' => 'required',
            'name_en' => 'required',
            'role_ar' => 'required',
            'role_en' => 'required',
        ]);

        $data = $request->all();
        $data['is_visible'] = $request->boolean('is_visible', true);
        $testimonial->update($data);
        return redirect()->route('admin.testimonials.index')->with('success', __('admin_flash_updated'));
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();
        return redirect()->route('admin.testimonials.index')->with('success', __('admin_flash_deleted'));
    }

    public function toggle(Testimonial $testimonial)
    {
        $testimonial->update(['is_visible' => ! $testimonial->is_visible]);
        return back()->with('success', __('admin_flash_visibility_changed'));
    }
}
