<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Проекти, де користувач є власником
    public function ownedProjects()
    {
        return $this->hasMany(Project::class, 'owner_id');
    }

    // Проекти, де користувач є учасником
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_user')
                    ->withPivot('role')
                    ->withTimestamps();
    }

    // Задачі, де користувач є автором
    public function tasks()
    {
        return $this->hasMany(Task::class, 'author_id');
    }

    // Задачі, призначені користувачу
    public function assignedTasks()
    {
        return $this->hasMany(Task::class, 'assignee_id');
    }

    // Коментарі користувача
    public function comments()
    {
        return $this->hasMany(Comment::class, 'author_id');
    }

    // Перевірка прав доступу
    public function isProjectMember($projectId): bool
    {
        return $this->projects()->where('project_id', $projectId)->exists() ||
               $this->ownedProjects()->where('id', $projectId)->exists();
    }

    public function isProjectOwner($projectId): bool
    {
        return $this->ownedProjects()->where('id', $projectId)->exists();
    }
}
