<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchedulerLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'command',
        'output',
        'success',
        'execution_time',
        'run_at',
    ];

    protected $casts = [
        'run_at' => 'datetime',
        'success' => 'boolean',
    ];
}
