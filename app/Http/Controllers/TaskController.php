<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::with(['project', 'author', 'assignee', 'comments'])->get();
        return view('tasks.index', compact('tasks'));
    }

    public function show(Task $task)
    {
        $task->load(['project', 'author', 'assignee', 'comments.author']);
        return view('tasks.show', compact('task'));
    }
}
