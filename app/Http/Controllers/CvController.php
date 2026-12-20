<?php

namespace App\Http\Controllers;

use App\Models\Career;
use App\Models\Certificate;
use App\Models\Education;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Response;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CvController extends Controller
{
    public function download(): BinaryFileResponse
    {
        $ar = app()->getLocale() === 'ar';

        $fullName = $ar ? 'هديل عبد أبو صفية' : 'Hadeel Abed Abo Safiya';
        $role = $ar ? 'مطورة Full Stack ومصممة جرافيك' : 'Full Stack Developer & Graphic Designer';
        $phone = '+972 59 487 5014';
        $email = 'hadeeliug@gmail.com';
        $location = $ar ? 'فلسطين' : 'Palestine';

        $careers = Career::where('is_visible', true)->orderBy('order')->get();
        $educations = Education::where('is_visible', true)->orderBy('order')->get();
        $certificates = Certificate::where('is_visible', true)->orderBy('order')->get();
        $technical = Skill::where('is_visible', true)->where('is_soft', false)->orderBy('id')->get();
        $soft = Skill::where('is_visible', true)->where('is_soft', true)->orderBy('id')->get();
        $projects = Project::where('is_visible', true)->get();

        $phpWord = new PhpWord();
        $tmpDir = storage_path('app/private/cv');
        if (!is_dir($tmpDir)) {
            mkdir($tmpDir, 0755, true);
        }
        \PhpOffice\PhpWord\Settings::setTempDir($tmpDir);
        \PhpOffice\PhpWord\Settings::setDefaultRtl($ar);
        $phpWord->setDefaultFontName('Arial');
        $phpWord->setDefaultFontSize(10.5);

        $section = $phpWord->addSection([
            'orientation' => 'portrait',
            'marginTop' => 1100,
            'marginBottom' => 1100,
            'marginLeft' => 1100,
            'marginRight' => 1100,
        ]);

        $align = $ar ? Jc::RIGHT : Jc::LEFT;

        $heading = function (string $text) use ($section, $align, $ar) {
            $section->addText(
                $text,
                ['name' => 'Arial', 'size' => 13, 'bold' => true, 'color' => 'A5576D'],
                ['alignment' => $align, 'bidi' => $ar, 'spaceBefore' => 280, 'spaceAfter' => 100]
            );
        };

        $para = function (string $text, bool $bold = false) use ($section, $align, $ar) {
            $section->addText(
                $text,
                ['name' => 'Arial', 'size' => 10.5, 'bold' => $bold],
                ['alignment' => $align, 'bidi' => $ar, 'spaceAfter' => 80]
            );
        };

        $section->addText(
            $fullName,
            ['name' => 'Arial', 'size' => 22, 'bold' => true],
            ['alignment' => $align, 'bidi' => $ar, 'spaceAfter' => 40]
        );
        $section->addText(
            $role,
            ['name' => 'Arial', 'size' => 12, 'color' => '666666'],
            ['alignment' => $align, 'bidi' => $ar, 'spaceAfter' => 160]
        );
        $para($phone . '  |  ' . $email . '  |  ' . $location);
        $para(__('cv_profiles') . ': LinkedIn - https://www.linkedin.com/in/hadeel-abo-safiya-a54082288   GitHub - https://github.com/HadeelAbed');
        $para(__('cv_portfolio') . ': ' . url('/'));

        // Summary
        $heading(__('cv_summary'));
        $para(__('hero_desc'));
        $para(__('about_text_1'));
        $para(__('about_text_2'));

        // Experience
        if ($careers->isNotEmpty()) {
            $heading(__('cv_experience'));
            foreach ($careers as $c) {
                $para(($c->role ?? '') . ' — ' . ($c->company ?? ''), true);
                $para($c->date ?? '');
                if ($c->description) {
                    $para($c->description);
                }
            }
        }

        // Education
        if ($educations->isNotEmpty()) {
            $heading(__('cv_education'));
            foreach ($educations as $e) {
                $para($e->title ?? '', true);
                $para(($e->school ?? '') . ($e->year ? '  |  ' . $e->year : ''));
            }
        }

        // Technical skills
        if ($technical->isNotEmpty()) {
            $heading(__('cv_technical_skills'));
            $para($technical->pluck('name')->implode('، '));
        }

        // Soft skills
        if ($soft->isNotEmpty()) {
            $heading(__('cv_soft_skills'));
            $para($soft->pluck('name')->implode('، '));
        }

        // Certificates
        if ($certificates->isNotEmpty()) {
            $heading(__('cv_certificates'));
            foreach ($certificates as $cn) {
                $para(($cn->title ?? '') . ($cn->date ? '  |  ' . $cn->date : ''), true);
            }
        }

        // Projects
        if ($projects->isNotEmpty()) {
            $heading(__('cv_projects'));
            foreach ($projects as $p) {
                $cat = $p->category === 'design' ? __('cv_category_design') : __('cv_category_programming');
                $txt = ($p->title ?? '') . '  (' . $cat . ')';
                if ($p->link) {
                    $txt .= '  —  ' . $p->link;
                }
                $para($txt);
            }
        }

        $dir = storage_path('app/private/cv');
        $file = $dir . '/cv_' . bin2hex(random_bytes(6)) . '.docx';
        IOFactory::createWriter($phpWord, 'Word2007')->save($file);

        return response()
            ->download($file, 'Hadeel-Abo-Safiya-CV.docx', [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            ])
            ->deleteFileAfterSend(true);
    }
}