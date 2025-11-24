<?php

namespace App\Listeners;

use App\Events\TaskCreated;
use App\Jobs\SendTelegramMessageJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendTaskTelegramNotification implements ShouldQueue
{
    public function handle(TaskCreated $event): void
    {
        $event->task->load(['project', 'author', 'assignee']);

        $message = $this->formatTaskMessage($event->task);
        SendTelegramMessageJob::dispatch($message);
    }

    private function formatTaskMessage($task): string
    {
        return "📋 <b>Нова задача створена</b>\n\n"
            . "📝 <b>Задача:</b> {$task->title}\n"
            . "🏷️ <b>Проект:</b> {$task->project->name}\n"
            . "👤 <b>Автор:</b> {$task->author->name}\n"
            . "🎯 <b>Виконавець:</b> " . ($task->assignee->name ?? 'Не призначено') . "\n"
            . "📊 <b>Статус:</b> " . $this->getStatusText($task->status) . "\n"
            . "🚨 <b>Пріоритет:</b> " . $this->getPriorityText($task->priority) . "\n"
            . "📅 <b>Термін:</b> " . ($task->due_date ? $task->due_date->format('d.m.Y') : 'Не встановлено');
    }

    private function getStatusText(string $status): string
    {
        return match($status) {
            'todo' => '📝 To Do',
            'in_progress' => '🔄 В роботі',
            'review' => '👀 На перевірці',
            'done' => '✅ Виконано',
            default => $status,
        };
    }

    private function getPriorityText(string $priority): string
    {
        return match($priority) {
            'low' => '📗 Низький',
            'medium' => '📘 Середній',
            'high' => '📙 Високий',
            'urgent' => '📕 Терміново',
            default => $priority,
        };
    }
}
