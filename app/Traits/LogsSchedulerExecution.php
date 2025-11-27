<?php

namespace App\Traits;

use App\Models\SchedulerLog;
use Illuminate\Support\Facades\Log;

trait LogsSchedulerExecution
{
    protected function logSchedulerExecution(string $command, string $output, bool $success, float $executionTime): void
    {
        try {
            SchedulerLog::create([
                'command' => $command,
                'output' => $output,
                'success' => $success,
                'execution_time' => $executionTime,
                'run_at' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error('Помилка ', [
                'command' => $command,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
