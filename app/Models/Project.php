<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'name',
        'description',
    ];

    // Власник проекту
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    // Учасники проекту
    public function users()
    {
        return $this->belongsToMany(User::class, 'project_user')
                    ->withPivot('role')
                    ->withTimestamps();
    }

    // Задачі проекту
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    // Коментарі в проекті (через задачі)
    public function comments()
    {
        return $this->hasManyThrough(Comment::class, Task::class);
    }
}
