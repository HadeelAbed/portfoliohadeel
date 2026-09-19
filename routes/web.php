<?php

use Illuminate\Support\Facades\Route;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Support\Facades\Session;

Route::get('/', function () {
    $sectionVisible = \App\Models\Setting::sectionVisibility();
    $designVisible = \App\Models\Setting::bool('section_projects_design_visible', true);
    $programmingVisible = \App\Models\Setting::bool('section_projects_programming_visible', true);
    $visibleProjectCategories = [];
    if ($designVisible) {
        $visibleProjectCategories[] = 'design';
    }
    if ($programmingVisible) {
        $visibleProjectCategories[] = 'programming';
    }
    $projects = Project::where('is_visible', true)->whereIn('category', $visibleProjectCategories)->get();
    $skills = Skill::where('is_visible', true)->get();
    $careers = \App\Models\Career::where('is_visible', true)->orderBy('order')->get();
    $educations = \App\Models\Education::where('is_visible', true)->orderBy('order')->get();
    $testimonials = \App\Models\Testimonial::where('is_visible', true)->orderBy('order')->get();
    $certificates = \App\Models\Certificate::where('is_visible', true)->orderBy('order')->get();
    return view('welcome', compact('projects', 'skills', 'careers', 'educations', 'testimonials', 'certificates', 'sectionVisible', 'designVisible', 'programmingVisible'));
})->name('home');

Route::get('/projects/{category}', function ($category) {
    if (!in_array($category, ['programming', 'design'])) {
        abort(404);
    }
    if (!\App\Models\Setting::bool("section_projects_{$category}_visible", true)) {
        abort(404);
    }
    $projects = Project::where('is_visible', true)->where('category', $category)->get();
    return view('projects.category', compact('projects', 'category'));
})->name('projects.category');

Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['ar', 'en'])) {
        Session::put('locale', $locale);
    }
    return redirect()->back();
})->name('lang.switch');

// Contact Form
Route::post('/contact', [\App\Http\Controllers\MessageController::class, 'store'])->name('contact.store');

// CV Download (ATS-friendly DOCX)
Route::get('/cv', [\App\Http\Controllers\CvController::class, 'download'])->name('cv.download');

// SEO: robots.txt
Route::get('/robots.txt', function () {
    return response("User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /login\n\nSitemap: " . url('/sitemap.xml') . "\n")
        ->header('Content-Type', 'text/plain');
});

// SEO: sitemap.xml
Route::get('/sitemap.xml', function () {
    $base = url('/');
    $entries = [
        ['loc' => $base, 'lastmod' => now()->toDateString(), 'priority' => '1.0'],
    ];

    if (\App\Models\Setting::bool('section_projects_programming_visible', true)) {
        $entries[] = ['loc' => $base . '/projects/programming', 'lastmod' => now()->toDateString(), 'priority' => '0.8'];
    }
    if (\App\Models\Setting::bool('section_projects_design_visible', true)) {
        $entries[] = ['loc' => $base . '/projects/design', 'lastmod' => now()->toDateString(), 'priority' => '0.8'];
    }

    $homeImages = [];
    foreach (\App\Models\Project::where('is_visible', true)->get() as $project) {
        foreach (array_merge([$project->image], $project->images ?? []) as $img) {
            if ($img && \Illuminate\Support\Facades\Storage::disk('public')->exists($img)) {
                $homeImages[] = asset('storage/' . $img);
            }
        }
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
    foreach ($entries as $e) {
        $xml .= "  <url>\n";
        $xml .= '    <loc>' . $e['loc'] . "</loc>\n";
        $xml .= '    <lastmod>' . $e['lastmod'] . "</lastmod>\n";
        $xml .= "    <changefreq>monthly</changefreq>\n";
        $xml .= '    <priority>' . $e['priority'] . "</priority>\n";
        if ($e['loc'] === $base) {
            foreach (array_unique($homeImages) as $img) {
                $xml .= '    <image:image><image:loc>' . $img . "</image:loc></image:image>\n";
            }
        }
        $xml .= "  </url>\n";
    }
    $xml .= '</urlset>' . "\n";

    return response($xml)->header('Content-Type', 'application/xml');
})->name('sitemap');

// Auth Routes
Route::get('/login', [\App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login']);
Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware([\App\Http\Middleware\AuthMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('projects', \App\Http\Controllers\Admin\ProjectController::class);
    Route::post('projects/{project}/toggle', [\App\Http\Controllers\Admin\ProjectController::class, 'toggle'])->name('projects.toggle');
    Route::resource('skills', \App\Http\Controllers\Admin\SkillController::class);
    Route::post('skills/{skill}/toggle', [\App\Http\Controllers\Admin\SkillController::class, 'toggle'])->name('skills.toggle');
    Route::resource('careers', \App\Http\Controllers\Admin\CareerController::class);
    Route::post('careers/{career}/toggle', [\App\Http\Controllers\Admin\CareerController::class, 'toggle'])->name('careers.toggle');
    Route::resource('educations', \App\Http\Controllers\Admin\EducationController::class);
    Route::post('educations/{education}/toggle', [\App\Http\Controllers\Admin\EducationController::class, 'toggle'])->name('educations.toggle');
    Route::resource('certificates', \App\Http\Controllers\Admin\CertificateController::class);
    Route::post('certificates/{certificate}/toggle', [\App\Http\Controllers\Admin\CertificateController::class, 'toggle'])->name('certificates.toggle');
    Route::resource('testimonials', \App\Http\Controllers\Admin\TestimonialController::class);
    Route::post('testimonials/{testimonial}/toggle', [\App\Http\Controllers\Admin\TestimonialController::class, 'toggle'])->name('testimonials.toggle');
    Route::post('sections/{section}/toggle', [\App\Http\Controllers\Admin\SectionController::class, 'toggle'])->name('sections.toggle');
    Route::post('sections/category/{category}/toggle', [\App\Http\Controllers\Admin\SectionController::class, 'toggleCategory'])->name('sections.category.toggle');
    Route::resource('messages', \App\Http\Controllers\Admin\MessageController::class)->only(['index', 'show', 'destroy']);
    Route::post('messages/{message}/reply', [\App\Http\Controllers\Admin\MessageController::class, 'sendReply'])->name('messages.reply');
    Route::get('texts', [\App\Http\Controllers\Admin\SiteTextController::class, 'index'])->name('texts.index');
    Route::post('texts', [\App\Http\Controllers\Admin\SiteTextController::class, 'save'])->name('texts.save');
    Route::post('texts/cv-toggle', [\App\Http\Controllers\Admin\SiteTextController::class, 'toggleCv'])->name('texts.cv-toggle');
});
