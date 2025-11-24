<?php

namespace App\Jobs;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendTaskCreatedNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Task $task) // Додаємо public
    {
    }

    public function handle(): void
    {
        $this->task->load(['project', 'author', 'assignee']);

        Log::info("Task created notification", [
            'task_id' => $this->task->id,
            'task_title' => $this->task->title,
            'project_id' => $this->task->project_id,
            'author_id' => $this->task->author_id,
            'assignee_id' => $this->task->assignee_id,
            'processed_at' => now()->toISOString()
        ]);

        $this->info("Notification sent for task: {$this->task->title}");
    }

    private function info(string $message): void
    {
        Log::info($message);
    }
}
