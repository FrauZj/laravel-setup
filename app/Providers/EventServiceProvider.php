<?php
// app/Providers/EventServiceProvider.php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Events\TaskCreated;
use App\Events\CommentCreated;
use App\Listeners\SendTaskCreatedNotificationListener;
use App\Listeners\SendTaskTelegramNotification;
use App\Listeners\SendCommentTelegramNotification;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        TaskCreated::class => [
            SendTaskCreatedNotificationListener::class,
            SendTaskTelegramNotification::class,
        ],
        CommentCreated::class => [
            SendCommentTelegramNotification::class,
        ],
    ];

    public function boot(): void
    {
        //
    }
}
