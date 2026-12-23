<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\SiteText;
use App\Support\HeroPhoto;
use App\Support\ImageUploadOptimizer;
use App\Support\MediaData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
            'heroPhoto' => HeroPhoto::url(),
        ]);
    }

    public function uploadHeroPhoto(Request $request)
    {
        // The legacy admin group excludes CSRF middleware; protect these new mutations.
        $this->verifyHeroPhotoToken($request);
        $request->validate([
            'hero_photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120|dimensions:max_width=4096,max_height=4096',
        ]);

        $disk = Storage::disk('public');
        $previous = Setting::get('hero_photo');
        $path = ImageUploadOptimizer::store($request->file('hero_photo'), 'hero');

        if (! HeroPhoto::isManaged($path) || ! $disk->exists($path)) {
            return back()->withErrors(['hero_photo' => 'تعذر حفظ الصورة. حاولي مرة أخرى.']);
        }

        try {
            Setting::set('hero_photo', $path);
        } catch (\Throwable $e) {
            $disk->delete($path);
            MediaData::forget($path);
            throw $e;
        }

        if (HeroPhoto::isManaged($previous) && $previous !== $path) {
            $disk->delete($previous);
            MediaData::forget($previous);
        }

        return back()->with('success', 'تم تحديث صورة البورتفليو.');
    }

    public function removeHeroPhoto(Request $request)
    {
        $this->verifyHeroPhotoToken($request);
        $previous = Setting::get('hero_photo');
        Setting::set('hero_photo', '');
        if (HeroPhoto::isManaged($previous)) {
            Storage::disk('public')->delete($previous);
            MediaData::forget($previous);
        }

        return back()->with('success', 'تم إخفاء صورة البورتفليو.');
    }

    private function verifyHeroPhotoToken(Request $request): void
    {
        $token = $request->input('_token');
        abort_unless(is_string($token) && hash_equals((string) $request->session()->token(), $token), 419);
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
