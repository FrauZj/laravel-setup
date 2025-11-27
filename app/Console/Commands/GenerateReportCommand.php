<?php
// app/Console/Commands/GenerateReportCommand.php

namespace App\Console\Commands;

use App\Models\Project;
use App\Models\Report;
use App\Models\SchedulerLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class GenerateReportCommand extends Command
{
    protected $signature = 'app:generate-report
                            {--period-start= : Початок періоду (Y-m-d)}
                            {--period-end= : Кінець періоду (Y-m-d)}
                            {--save-file : Зберегти звіт у файл}';

    protected $description = 'Генерує звіт по задачах у проектах за статусами';

    public function handle(): int
    {
        $startTime = microtime(true);

        try {
            $periodStart = $this->option('period-start')
                ? Carbon::parse($this->option('period-start'))
                : now()->startOfWeek();

            $periodEnd = $this->option('period-end')
                ? Carbon::parse($this->option('period-end'))
                : now()->endOfWeek();

            $this->info("Генерація звіту за період: {$periodStart->format('Y-m-d')} - {$periodEnd->format('Y-m-d')}");

            // Збір статистики по проектах
            $projects = Project::with(['owner'])->withCount([
                'tasks as tasks_todo_count' => function($query) use ($periodStart, $periodEnd) {
                    $query->where('status', 'todo')
                          ->whereBetween('created_at', [$periodStart, $periodEnd]);
                },
                'tasks as tasks_in_progress_count' => function($query) use ($periodStart, $periodEnd) {
                    $query->where('status', 'in_progress')
                          ->whereBetween('created_at', [$periodStart, $periodEnd]);
                },
                'tasks as tasks_review_count' => function($query) use ($periodStart, $periodEnd) {
                    $query->where('status', 'review')
                          ->whereBetween('created_at', [$periodStart, $periodEnd]);
                },
                'tasks as tasks_done_count' => function($query) use ($periodStart, $periodEnd) {
                    $query->where('status', 'done')
                          ->whereBetween('created_at', [$periodStart, $periodEnd]);
                },
                'tasks as tasks_expired_count' => function($query) use ($periodStart, $periodEnd) {
                    $query->where('status', 'expired')
                          ->whereBetween('created_at', [$periodStart, $periodEnd]);
                }
            ])->get();

            $reportData = [
                'period' => [
                    'start' => $periodStart->toISOString(),
                    'end' => $periodEnd->toISOString(),
                ],
                'generated_at' => now()->toISOString(),
                'total_projects' => $projects->count(),
                'projects' => []
            ];

            foreach ($projects as $project) {
                $reportData['projects'][] = [
                    'id' => $project->id,
                    'name' => $project->name,
                    'owner' => $project->owner->name ?? 'Unknown',
                    'statistics' => [
                        'todo' => $project->tasks_todo_count,
                        'in_progress' => $project->tasks_in_progress_count,
                        'review' => $project->tasks_review_count,
                        'done' => $project->tasks_done_count,
                        'expired' => $project->tasks_expired_count,
                        'total' => $project->tasks_todo_count +
                                  $project->tasks_in_progress_count +
                                  $project->tasks_review_count +
                                  $project->tasks_done_count +
                                  $project->tasks_expired_count
                    ]
                ];
            }

            // Загальна статистика
            $reportData['total_tasks'] = collect($reportData['projects'])->sum('statistics.total');
            $reportData['total_todo'] = collect($reportData['projects'])->sum('statistics.todo');
            $reportData['total_in_progress'] = collect($reportData['projects'])->sum('statistics.in_progress');
            $reportData['total_review'] = collect($reportData['projects'])->sum('statistics.review');
            $reportData['total_done'] = collect($reportData['projects'])->sum('statistics.done');
            $reportData['total_expired'] = collect($reportData['projects'])->sum('statistics.expired');

            // Збереження в базу даних
            $report = Report::create([
                'period_start' => $periodStart,
                'period_end' => $periodEnd,
                'payload' => $reportData,
                'path' => null,
            ]);

            $this->info("Звіт збережено в базу даних. ID: {$report->id}");

            // Збереження у файл
            $filePath = null;
            if ($this->option('save-file')) {
                $fileName = "reports/task_report_{$periodStart->format('Y_m_d')}_{$periodEnd->format('Y_m_d')}.json";
                Storage::put($fileName, json_encode($reportData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

                $report->update(['path' => $fileName]);
                $filePath = $fileName;
                $this->info("Файл звіту збережено: storage/app/{$fileName}");
            }

            $executionTime = microtime(true) - $startTime;
            $output = "Звіт успішно згенеровано. ID: {$report->id}, Задач: {$reportData['total_tasks']}";

            if ($filePath) {
                $output .= ", Файл: {$filePath}";
            }

            SchedulerLog::create([
                'command' => 'app:generate-report',
                'output' => $output,
                'success' => true,
                'execution_time' => $executionTime,
                'run_at' => now(),
            ]);

            Log::info('Report generated successfully', [
                'report_id' => $report->id,
                'total_tasks' => $reportData['total_tasks'],
                'period' => "{$periodStart->format('Y-m-d')} - {$periodEnd->format('Y-m-d')}",
            ]);

            $this->info("Загальна статистика:");
            $this->info("Всього задач: {$reportData['total_tasks']}");
            $this->info("To Do: {$reportData['total_todo']} | In Progress: {$reportData['total_in_progress']} | Review: {$reportData['total_review']} | Done: {$reportData['total_done']} | Expired: {$reportData['total_expired']}");

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $executionTime = microtime(true) - $startTime;
            $errorMessage = "Помилка генерації звіту: " . $e->getMessage();

            $this->error($errorMessage);

            SchedulerLog::create([
                'command' => 'app:generate-report',
                'output' => $errorMessage,
                'success' => false,
                'execution_time' => $executionTime,
                'run_at' => now(),
            ]);

            Log::error('Помилка генерації репорту', [
                'error' => $e->getMessage(),
            ]);

            return Command::FAILURE;
        }
    }
}
