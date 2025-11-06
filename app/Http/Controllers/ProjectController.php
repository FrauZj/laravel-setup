<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{

    public function index(Request $request)
    {
        $user = $request->user();

        $projects = $user->projects()
            ->with('owner')
            ->withCount('tasks')
            ->get()
            ->merge($user->ownedProjects()->withCount('tasks')->get());

        return response()->json($projects);
    }

    public function store(StoreProjectRequest $request)
    {
        $project = Project::create([
            'owner_id' => $request->user()->id,
            'name' => $request->name,
            'description' => $request->description,
        ]);

        // Додати власника як учасника проекту
        $project->users()->attach($request->user()->id, ['role' => 'owner']);

        return response()->json($project, 201);
    }

    public function show(Request $request, Project $project)
    {
        $user = $request->user();

        if (!$user->isProjectMember($project->id) && !$user->isProjectOwner($project->id)) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $project->load('owner', 'users', 'tasks.assignee');

        return response()->json($project);
    }

    public function update(StoreProjectRequest $request, Project $project)
    {
        if (!$request->user()->isProjectOwner($project->id)) {
            return response()->json(['error' => 'Access denied. Project owner required.'], 403);
        }

        $project->update($request->validated());

        return response()->json($project);
    }

    public function destroy(Request $request, Project $project)
    {
        if (!$request->user()->isProjectOwner($project->id)) {
            return response()->json(['error' => 'Access denied. Project owner required.'], 403);
        }

        $project->delete();

        return response()->json(['message' => 'Project deleted successfully']);
    }

    // Спеціальний метод для отримання задач проекту
    public function projectTasks(Request $request, Project $project)
    {
        $user = $request->user();

        if (!$user->isProjectMember($project->id)) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $tasks = $project->tasks()->with('author', 'assignee')->get();

        return response()->json($tasks);
    }

    // Метод для участників проекту
    public function projectUsers(Request $request, Project $project)
    {
        $user = $request->user();

        if (!$user->isProjectMember($project->id)) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $users = $project->users()->get();

        return response()->json($users);
    }
}
