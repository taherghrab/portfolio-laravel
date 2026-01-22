<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\Project;

class HomeController extends Controller
{
    public function index()
    {
        $skills = Skill::orderBy('category')
            ->get()
            ->groupBy('category');

        $projects = Project::latest()->take(6)->get();

        return view('pages.home', compact('skills', 'projects'));
    }
}
