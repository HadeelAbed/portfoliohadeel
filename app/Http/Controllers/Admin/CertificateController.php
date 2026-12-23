<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Setting;
use App\Support\ImageUploadOptimizer;
use App\Support\MediaData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    public function index()
    {
        $certificates = Certificate::orderBy('order')->get();
        $sectionVisible = Setting::sectionVisibility();
        return view('admin.certificates.index', compact('certificates', 'sectionVisible'));
    }

    public function create()
    {
        return view('admin.certificates.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title_ar' => 'required',
            'title_en' => 'required',
            'date_ar' => 'nullable',
            'date_en' => 'nullable',
            'image' => 'nullable|image|max:20480',
        ]);

        $data = $request->except('image');
        if ($request->hasFile('image')) {
            $data['image'] = ImageUploadOptimizer::store($request->file('image'), 'certificates');
        }
        $data['is_visible'] = $request->boolean('is_visible', true);
        Certificate::create($data);
        return redirect()->route('admin.certificates.index')->with('success', __('admin_flash_added'));
    }

    public function edit(Certificate $certificate)
    {
        return view('admin.certificates.edit', compact('certificate'));
    }

    public function update(Request $request, Certificate $certificate)
    {
        $request->validate([
            'title_ar' => 'required',
            'title_en' => 'required',
            'date_ar' => 'nullable',
            'date_en' => 'nullable',
            'image' => 'nullable|image|max:20480',
        ]);

        $data = $request->except('image', 'remove_image');
        if ($request->hasFile('image')) {
            $newImage = ImageUploadOptimizer::store($request->file('image'), 'certificates');
            if ($certificate->image && $certificate->image !== $newImage) {
                Storage::disk('public')->delete($certificate->image);
                MediaData::forget($certificate->image);
            }
            $data['image'] = $newImage;
        } elseif ($request->boolean('remove_image')) {
            if ($certificate->image) {
                Storage::disk('public')->delete($certificate->image);
                MediaData::forget($certificate->image);
            }
            $data['image'] = null;
        }
        $data['is_visible'] = $request->boolean('is_visible', true);
        $certificate->update($data);
        return redirect()->route('admin.certificates.index')->with('success', __('admin_flash_updated'));
    }

    public function destroy(Certificate $certificate)
    {
        if ($certificate->image) {
            Storage::disk('public')->delete($certificate->image);
            MediaData::forget($certificate->image);
        }
        $certificate->delete();
        return redirect()->route('admin.certificates.index')->with('success', __('admin_flash_deleted'));
    }

    public function toggle(Certificate $certificate)
    {
        $certificate->update(['is_visible' => ! $certificate->is_visible]);
        return back()->with('success', __('admin_flash_visibility_changed'));
    }
}
