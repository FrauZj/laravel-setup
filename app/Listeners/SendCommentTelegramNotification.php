<?php

namespace App\Listeners;

use App\Events\CommentCreated;
use App\Jobs\SendTelegramMessageJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendCommentTelegramNotification implements ShouldQueue
{
    public function handle(CommentCreated $event): void
    {
        $event->comment->load(['author', 'task.project']);

        $message = $this->formatCommentMessage($event->comment);
        SendTelegramMessageJob::dispatch($message);
    }

    private function formatCommentMessage($comment): string
    {
        return "💬 <b>Новий коментар до задачі</b>\n\n"
            . "📝 <b>Задача:</b> {$comment->task->title}\n"
            . "👤 <b>Автор коментаря:</b> {$comment->author->name}\n"
            . "💭 <b>Коментар:</b> " . \Str::limit($comment->body, 100) . "\n"
            . "🏷️ <b>Проект:</b> {$comment->task->project->name}";
    }
}
