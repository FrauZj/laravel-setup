<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with(['owner', 'users', 'tasks'])->get();
        return view('projects.index', compact('projects'));
    }

    public function show(Project $project)
    {
        $project->load(['owner', 'users', 'tasks.assignee', 'tasks.comments']);
        $users = User::all();
        return view('projects.show', compact('project', 'users'));
    }
}
