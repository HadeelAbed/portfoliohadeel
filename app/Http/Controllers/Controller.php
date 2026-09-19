<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function index()
{
    $skills = \App\Models\Skill::all();
    $projects = \App\Models\Project::all();
    
    return view('welcome', compact('skills', 'projects'));
}
}
