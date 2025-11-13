<?php

namespace App\Console\Commands;

use App\Models\Project;
use App\Models\Report;
use App\Models\Task;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class GenerateReportCommand extends Command
{
    protected $signature = 'app:generate-report
                            {--period-start= : Початок періоду (Y-m-d)}
                            {--period-end= : Кінець періоду (Y-m-d)}
                            {--save-file : Зберегти звіт у файл}';

    protected $description = 'Генерує звіт по задачах у проектах за статусами';

    public function handle(): int
    {
        $periodStart = $this->option('period-start')
            ? Carbon::parse($this->option('period-start'))
            : now()->startOfMonth();

        $periodEnd = $this->option('period-end')
            ? Carbon::parse($this->option('period-end'))
            : now()->endOfMonth();

        $this->info("Генерація звіту за період: {$periodStart->format('Y-m-d')} - {$periodEnd->format('Y-m-d')}");

        // Збір статистики по проектах
        $projects = Project::withCount([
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
                $query->where('due_date', '<', now())
                      ->where('status', '!=', 'done')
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
                'owner' => $project->owner->name,
                'statistics' => [
                    'todo' => $project->tasks_todo_count,
                    'in_progress' => $project->tasks_in_progress_count,
                    'review' => $project->tasks_review_count,
                    'done' => $project->tasks_done_count,
                    'expired' => $project->tasks_expired_count,
                    'total' => $project->tasks_todo_count +
                              $project->tasks_in_progress_count +
                              $project->tasks_review_count +
                              $project->tasks_done_count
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
            'name' => 'Task Statistics Report',
            'period_start' => $periodStart,
            'period_end' => $periodEnd,
            'payload' => $reportData,
            'file_path' => null,
        ]);

        $this->info("Звіт збережено в базу даних. ID: {$report->id}");

        // Збереження у файл (якщо потрібно)
        if ($this->option('save-file')) {
            $fileName = "reports/task_report_{$periodStart->format('Y_m_d')}_{$periodEnd->format('Y_m_d')}.json";
            Storage::put($fileName, json_encode($reportData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            $report->update(['file_path' => $fileName]);
            $this->info("Файл звіту збережено: storage/app/{$fileName}");
        }

        // Вивід зведеної інформації
        $this->table(
            ['Проект', 'To Do', 'In Progress', 'Review', 'Done', 'Expired', 'Всього'],
            collect($reportData['projects'])->map(function($project) {
                return [
                    $project['name'],
                    $project['statistics']['todo'],
                    $project['statistics']['in_progress'],
                    $project['statistics']['review'],
                    $project['statistics']['done'],
                    $project['statistics']['expired'],
                    $project['statistics']['total']
                ];
            })->toArray()
        );

        $this->info("Загальна статистика:");
        $this->info("Всього задач: {$reportData['total_tasks']}");
        $this->info("To Do: {$reportData['total_todo']} | In Progress: {$reportData['total_in_progress']} | Review: {$reportData['total_review']} | Done: {$reportData['total_done']} | Expired: {$reportData['total_expired']}");

        return Command::SUCCESS;
    }
}
