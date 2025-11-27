<?php
// app/Console/Commands/CheckExpiredTasks.php

namespace App\Console\Commands;

use App\Models\SchedulerLog;
use App\Models\Task;
use App\Services\TelegramService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CheckExpiredTasks extends Command
{
    protected $signature = 'app:check-expired-tasks';
    protected $description = 'Перевірка останніх задач';

    public function handle(TelegramService $telegramService): int
    {
        $startTime = microtime(true);

        try {
            $this->info('Пошук прострочених задач...');

            $expiredThreshold = now()->subDays(7);

            $expiredTasks = Task::where('status', 'in_progress')
                ->where('updated_at', '<', $expiredThreshold)
                ->with(['project', 'author', 'assignee'])
                ->get();

            $this->info("Знайдено оновленних тасків: " . $expiredTasks->count());

            $processedCount = 0;

            foreach ($expiredTasks as $task) {
                try {
                    $oldStatus = $task->status;

                    $task->update(['status' => 'todo']);
                    Log::info('Таск прострочено', [
                        'task_id' => $task->id,
                        'task_title' => $task->title,
                        'old_status' => $oldStatus,
                        'new_status' => 'todo',
                    ]);

                    $message = "⚠️ <b>Задача прострочена</b>\n\n"
                        . "📝 <b>Задача:</b> {$task->title}\n"
                        . "🏷️ <b>Проект:</b> {$task->project->name}\n"
                        . "👤 <b>Виконавець:</b> " . ($task->assignee->name ?? 'Не призначено') . "\n"
                        . "📅 <b>В роботі з:</b> " . $task->updated_at->format('d.m.Y') . "\n"
                        . "🔄 <b>Статус змінено на:</b> To Do (прострочено)";

                    $telegramService->sendMessage($message);

                    $processedCount++;
                    $this->info("Оновлена задача: {$task->title}");

                } catch (\Exception $e) {
                    Log::error('Помилка ', [
                        'task_id' => $task->id,
                        'error' => $e->getMessage(),
                    ]);
                    $this->error("Помилка  {$task->id}: " . $e->getMessage());
                }
            }

            $executionTime = microtime(true) - $startTime;
            $output = "Процессуємо {$processedCount} прострочені таски {$expiredTasks->count()} знайдено";

            SchedulerLog::create([
                'command' => 'app:check-expired-tasks',
                'output' => $output,
                'success' => true,
                'execution_time' => $executionTime,
                'run_at' => now(),
            ]);

            $this->info("Процесовано: {$processedCount} тасків");
            Log::info('Перевірка пройдена', [
                'processed_count' => $processedCount,
                'total_found' => $expiredTasks->count(),
            ]);

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $executionTime = microtime(true) - $startTime;
            $errorMessage = "Помилка перевірки: " . $e->getMessage();

            SchedulerLog::create([
                'command' => 'app:check-expired-tasks',
                'output' => $errorMessage,
                'success' => false,
                'execution_time' => $executionTime,
                'run_at' => now(),
            ]);

            Log::error('Перевірка не пройдена ', [
                'error' => $e->getMessage(),
            ]);

            $this->error("Помилка " . $errorMessage);
            return Command::FAILURE;
        }
    }
}
