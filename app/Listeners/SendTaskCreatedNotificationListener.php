<?php

namespace App\Listeners;

use App\Events\TaskCreated;
use App\Jobs\SendTaskCreatedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendTaskCreatedNotificationListener implements ShouldQueue
{
    public function handle(TaskCreated $event): void
    {
        $event->task->load(['project', 'author', 'assignee']);

        SendTaskCreatedNotification::dispatch($event->task);
    }
}
