<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use App\Events\TaskCreated;

class TaskController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request)
    {
        $query = Task::with(['project', 'author', 'assignee'])
            ->whereHas('project', function ($q) use ($request) {
                $q->whereHas('users', function ($q) use ($request) {
                    $q->where('users.id', $request->user()->id);
                });
            });

        // Фільтрація
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('assignee_id')) {
            $query->where('assignee_id', $request->assignee_id);
        }

        if ($request->has('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        if ($request->has('priority')) {
            $query->where('priority', $request->priority);
        }

        $tasks = $query->get();

        return response()->json($tasks);
    }

        public function store(StoreTaskRequest $request, Project $project)
    {
        $user = $request->user();

        if (!$user->isProjectMember($project->id) && !$user->isProjectOwner($project->id)) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $task = Task::create([
            'project_id' => $project->id,
            'author_id' => $user->id,
            'assignee_id' => $request->assignee_id,
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'priority' => $request->priority,
            'due_date' => $request->due_date,
        ]);

        $task->load('project', 'author', 'assignee');

        // Виклик події створення задачі
        TaskCreated::dispatch($task);

        return response()->json($task, 201);
    }

    public function show(Request $request, Task $task)
    {
        $user = $request->user();

        if (!$user->isProjectMember($task->project_id) && !$user->isProjectOwner($task->project_id)) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $task->load('project', 'author', 'assignee', 'comments.author');

        return response()->json($task);
    }

    public function update(StoreTaskRequest $request, Task $task)
    {
        $user = $request->user();

        if (!$user->isProjectMember($task->project_id) && !$user->isProjectOwner($task->project_id)) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        // Тільки автор або власник проекту можуть редагувати задачу
        if ($task->author_id !== $user->id && !$user->isProjectOwner($task->project_id)) {
            return response()->json(['error' => 'Access denied. Only task author or project owner can update task.'], 403);
        }

        $task->update($request->validated());

        $task->load('project', 'author', 'assignee');

        return response()->json($task);
    }

    public function destroy(Request $request, Task $task)
    {
        $user = $request->user();

        if (!$user->isProjectMember($task->project_id) && !$user->isProjectOwner($task->project_id)) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        // Тільки автор або власник проекту можуть видаляти задачу
        if ($task->author_id !== $user->id && !$user->isProjectOwner($task->project_id)) {
            return response()->json(['error' => 'Access denied. Only task author or project owner can delete task.'], 403);
        }

        $task->delete();

        return response()->json(['message' => 'Task deleted successfully']);
    }
}
