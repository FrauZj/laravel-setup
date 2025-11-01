<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            $stats = [
                'users_count' => User::count(),
                'projects_count' => Project::count(),
                'tasks_count' => Task::count(),
                'recent_tasks' => Task::with(['project', 'assignee'])->latest()->take(5)->get(),
            ];
        } catch (\Exception $e) {
            // Якщо таблиці ще не створені
            $stats = [
                'users_count' => 0,
                'projects_count' => 0,
                'tasks_count' => 0,
                'recent_tasks' => collect(),
            ];
        }

        return view('dashboard', compact('stats'));
    }
}
