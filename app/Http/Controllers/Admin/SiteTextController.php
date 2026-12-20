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
        $this->ensureBaseFiles();

        $liveAr = $this->readJson('ar.json');
        $liveEn = $this->readJson('en.json');
        $baseAr = $this->readJson('_base_ar.json');
        $baseEn = $this->readJson('_base_en.json');

        $keys = array_values(array_unique(array_merge(
            array_keys($liveAr),
            array_keys($liveEn),
            array_keys($baseAr),
            array_keys($baseEn)
        )));

        $groups = [];
        foreach ($keys as $key) {
            $defaultAr = $baseAr[$key] ?? $liveAr[$key] ?? null;
            $defaultEn = $baseEn[$key] ?? $liveEn[$key] ?? null;

            $groups[$this->groupLabel($key)][] = [
                'key' => $key,
                'default_ar' => $defaultAr,
                'default_en' => $defaultEn,
                'override_ar' => ($liveAr[$key] ?? null) !== $defaultAr ? ($liveAr[$key] ?? null) : null,
                'override_en' => ($liveEn[$key] ?? null) !== $defaultEn ? ($liveEn[$key] ?? null) : null,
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
        $this->ensureBaseFiles();

        $payload = $request->json()->all();
        if (!is_array($payload) || empty($payload)) {
            $payload = $request->all();
        }

        $liveAr = $this->readJson('ar.json');
        $liveEn = $this->readJson('en.json');
        $baseAr = $this->readJson('_base_ar.json');
        $baseEn = $this->readJson('_base_en.json');

        foreach ((array) ($payload['reset'] ?? []) as $key => $value) {
            if (array_key_exists($key, $baseAr)) {
                $liveAr[$key] = $baseAr[$key];
            }
            if (array_key_exists($key, $baseEn)) {
                $liveEn[$key] = $baseEn[$key];
            }
        }

        foreach ((array) ($payload['texts'] ?? []) as $key => $vals) {
            $ar = trim((string) ($vals['ar'] ?? ''));
            $en = trim((string) ($vals['en'] ?? ''));

            if (array_key_exists($key, $baseAr)) {
                $liveAr[$key] = $ar !== '' ? $ar : $baseAr[$key];
            } else {
                unset($liveAr[$key]);
            }

            if (array_key_exists($key, $baseEn)) {
                $liveEn[$key] = $en !== '' ? $en : $baseEn[$key];
            } else {
                unset($liveEn[$key]);
            }
        }

        try {
            $this->writeJson('ar.json', $liveAr);
            $this->writeJson('en.json', $liveEn);
        } catch (\Throwable $e) {
            $message = 'فشل حفظ النصوص: المجلد غير قابل للكتابة أو حدث خطأ.';

            if ($request->hasHeader('X-Requested-With')) {
                return response()->json(['ok' => false, 'message' => $message], 500);
            }

            return back()->withErrors(['save' => $message]);
        }

        if ($request->hasHeader('X-Requested-With')) {
            return response()->json(['ok' => true]);
        }

        return back()->with('success', __('admin_texts_saved'));
    }

    public function toggleCv()
    {
        Setting::set('show_cv_button', !Setting::bool('show_cv_button', false));

        return back()->with('success', __('admin_flash_section_visibility'));
    }

    protected function ensureBaseFiles(): void
    {
        foreach (['_base_ar.json', '_base_en.json'] as $base) {
            if (!is_file(lang_path($base))) {
                $live = $base === '_base_ar.json' ? 'ar.json' : 'en.json';
                if (is_file(lang_path($live))) {
                    @copy(lang_path($live), lang_path($base));
                } else {
                    @file_put_contents(lang_path($base), '{}');
                }
            }
        }
    }

    protected function readJson(string $name): array
    {
        $data = json_decode((string) file_get_contents(lang_path($name)), true);

        return is_array($data) ? $data : [];
    }

    protected function writeJson(string $name, array $data): void
    {
        ksort($data);

        file_put_contents(
            lang_path($name),
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );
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