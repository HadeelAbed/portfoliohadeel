<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Setting;
use Illuminate\Http\Request;

class StatsController extends Controller
{
    protected array $keys = [
        'stat_projects_count',
        'stat_years_experience',
        'stat_commitment',
        'stat_skills_count',
    ];

    public function index()
    {
        $stats = [
            'stat_projects_count' => Setting::get('stat_projects_count', Project::where('is_visible', true)->count()),
            'stat_years_experience' => Setting::get('stat_years_experience', '2'),
            'stat_commitment' => Setting::get('stat_commitment', '100'),
            'stat_skills_count' => Setting::get('stat_skills_count', Skill::where('is_visible', true)->count()),
        ];

        return view('admin.stats.index', compact('stats'));
    }

    public function save(Request $request)
    {
        foreach ($this->keys as $key) {
            Setting::set($key, trim((string) $request->input($key, '')));
        }

        return back()->with('success', __('admin_stats_saved'));
    }
}