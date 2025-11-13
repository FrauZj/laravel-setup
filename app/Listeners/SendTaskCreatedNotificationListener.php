<?php

namespace App\Listeners;

use App\Events\TaskCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Jobs\SendTaskCreatedNotification;

class SendTaskCreatedNotificationListener implements ShouldQueue
{
    public function handle(TaskCreated $event): void
    {
        // Додаємо завдання в чергу
        SendTaskCreatedNotification::dispatch($event->task);
    }
}
