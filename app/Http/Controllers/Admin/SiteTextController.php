<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\SiteText;
use Illuminate\Http\Request;

class SiteTextController extends Controller
{
    public function index()
    {
        $arFile = json_decode(file_get_contents(lang_path('ar.json')), true) ?? [];
        $enFile = json_decode(file_get_contents(lang_path('en.json')), true) ?? [];

        $baseKeys = array_keys($arFile);
        $extraKeys = array_values(array_diff(array_keys($enFile), $baseKeys));
        $customKeys = SiteText::pluck('key')->toArray();
        $keys = array_values(array_unique(array_merge($baseKeys, $extraKeys, $customKeys)));

        $overrides = SiteText::all()->keyBy('key');

        $groups = [];
        foreach ($keys as $key) {
            $row = $overrides->get($key);

            $groups[$this->groupLabel($key)][] = [
                'key' => $key,
                'default_ar' => $arFile[$key] ?? null,
                'default_en' => $enFile[$key] ?? null,
                'override_ar' => $row->value_ar ?? null,
                'override_en' => $row->value_en ?? null,
            ];
        }

        ksort($groups);

        return view('admin.texts.index', [
            'groups' => $groups,
            'cvVisible' => Setting::bool('show_cv_button', false),
        ]);
    }

    public function save(Request $request)
    {
        foreach ((array) $request->input('reset', []) as $key => $value) {
            SiteText::where('key', $key)->delete();
        }

        foreach ((array) $request->input('texts', []) as $key => $vals) {
            $ar = trim((string) ($vals['ar'] ?? ''));
            $en = trim((string) ($vals['en'] ?? ''));

            if ($ar === '' && $en === '') {
                SiteText::where('key', $key)->delete();
                continue;
            }

            SiteText::updateOrCreate(
                ['key' => $key],
                ['value_ar' => $ar !== '' ? $ar : null, 'value_en' => $en !== '' ? $en : null]
            );
        }

        return back()->with('success', __('admin_texts_saved'));
    }

    public function toggleCv()
    {
        Setting::set('show_cv_button', !Setting::bool('show_cv_button', false));

        return back()->with('success', __('admin_flash_section_visibility'));
    }

    protected function groupLabel(string $key): string
    {
        $segment = explode('_', $key)[0];

        $map = [
            'hero' => 'الهيرو والافتتاحية',
            'about' => 'نبذة عني',
            'services' => 'الخدمات',
            'projects' => 'المشاريع',
            'page' => 'صفحات المشاريع',
            'view' => 'المشاريع',
            'no' => 'المشاريع',
            'career' => 'الخبرات المهنية',
            'education' => 'التعليم',
            'edu' => 'التعليم',
            'certificates' => 'الشهادات والدورات',
            'skills' => 'المهارات',
            'technical' => 'المهارات',
            'professional' => 'المهارات',
            'core' => 'المهارات',
            'testimonials' => 'آراء العملاء',
            'testimonial' => 'آراء العملاء',
            'contact' => 'التواصل',
            'form' => 'نموذج التواصل',
            'rights' => 'التذييل',
            'footer' => 'التذييل',
            'logo' => 'التذييل',
            'cv' => 'السيرة الذاتية',
            'download' => 'السيرة الذاتية',
            'available' => 'الهيرو والافتتاحية',
            'hi' => 'الهيرو والافتتاحية',
            'admin' => 'لوحة التحكم',
            'dashboard' => 'لوحة التحكم',
        ];

        return $map[$segment] ?? 'أخرى';
    }
}