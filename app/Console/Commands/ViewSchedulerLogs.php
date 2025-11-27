<?php

namespace App\Console\Commands;

use App\Models\SchedulerLog;
use Illuminate\Console\Command;

class ViewSchedulerLogs extends Command
{
    protected $signature = 'scheduler:logs {--limit=10 : Кількість записів}';
    protected $description = 'Перегляд логів планувальника';

    public function handle(): int
    {
        $this->info("Поточний час сервера: " . now()->format('Y-m-d H:i:s'));
        $this->info("Часовий пояс: " . config('app.timezone'));
        $this->line("");

        $logs = SchedulerLog::latest()
            ->limit($this->option('limit'))
            ->get();

        if ($logs->isEmpty()) {
            $this->info('Логи планувальника відсутні');
            return Command::SUCCESS;
        }

        $this->info("Останні {$logs->count()} записів логів планувальника:");

        $this->table(
            ['Команда', 'Статус', 'Час виконання', 'Дата виконання'],
            $logs->map(function ($log) {
                return [
                    $log->command,
                    $log->success ? 'Успішно' : 'Помилка',
                    round($log->execution_time, 2) . 'с',
                    $log->run_at->format('Y-m-d H:i:s'),
                ];
            })
        );

        return Command::SUCCESS;
    }
}
