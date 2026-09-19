<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;

class SectionController extends Controller
{
    protected array $sections = Setting::SECTIONS;

    public function toggle(string $section)
    {
        abort_unless(in_array($section, $this->sections), 404);

        $key = "section_{$section}_visible";
        $current = Setting::bool($key, true);
        Setting::set($key, $current ? '0' : '1');

        return back()->with('success', __('admin_flash_section_visibility'));
    }

    public function toggleCategory(string $category)
    {
        abort_unless(in_array($category, ['design', 'programming']), 404);

        $key = "section_projects_{$category}_visible";
        $current = Setting::bool($key, true);
        Setting::set($key, $current ? '0' : '1');

        return back()->with('success', __('admin_flash_section_visibility'));
    }
}
