<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function about()
    {
        return view('about');
    }

    public function index()
    {
        // 6 data per halaman
        $projects = Project::paginate(6);
        return view('project', compact('projects'));
    }
    // Method Baru for Halaman Detail
    public function show($id)
    {
        $project = Project::findOrFail($id);
        return view('project-detail', compact('project'));
    }

    public function contact()
    {
        return view('contact');
    }
}
