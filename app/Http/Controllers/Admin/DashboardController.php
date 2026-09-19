<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Career;
use App\Models\Education;
use App\Models\Testimonial;
use App\Models\Setting;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProjects = Project::count();
        $totalSkills = Skill::count();
        $totalCareers = Career::count();
        $totalEducations = Education::count();
        $totalTestimonials = Testimonial::count();
        $programmingProjects = Project::where('category', 'programming')->count();
        $designProjects = Project::where('category', 'design')->count();
        $sectionVisible = Setting::sectionVisibility();

        return view('admin.dashboard', compact('totalProjects', 'totalSkills', 'totalCareers', 'totalEducations', 'totalTestimonials', 'programmingProjects', 'designProjects', 'sectionVisible'));
    }
}
