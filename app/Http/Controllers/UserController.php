<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::withCount([
            'ownedProjects',
            'projects',
            'tasks',
            'assignedTasks'
        ])->get();

        return view('users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load([
            'ownedProjects',
            'projects',
            'tasks' => function($query) {
                $query->latest()->take(5);
            },
            'assignedTasks' => function($query) {
                $query->latest()->take(5);
            }
        ]);

        return view('users.show', compact('user'));
    }
}
