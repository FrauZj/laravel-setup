<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Очищення таблиць
        DB::table('project_user')->delete();
        DB::table('comments')->delete();
        DB::table('tasks')->delete();
        DB::table('projects')->delete();
        DB::table('users')->delete();

        // Створення користувачів
        $users = [];
        for ($i = 1; $i <= 8; $i++) {
            $users[] = [
                'name' => "Користувач $i",
                'email' => "user$i@labworkone.com",
                'password' => Hash::make('password'),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('users')->insert($users);

        // Створення проектів
        $projects = [];
        for ($i = 1; $i <= 6; $i++) {
            $projects[] = [
                'owner_id' => rand(1, 8),
                'name' => "Проект $i",
                'description' => "Опис проекту $i",
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('projects')->insert($projects);

        // Додавання користувачів до проектів
        $projectUsers = [];
        for ($projectId = 1; $projectId <= 6; $projectId++) {
            $userIds = range(1, 8);
            shuffle($userIds);
            $selectedUsers = array_slice($userIds, 0, rand(2, 4));

            foreach ($selectedUsers as $userId) {
                $projectUsers[] = [
                    'project_id' => $projectId,
                    'user_id' => $userId,
                    'role' => 'member',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }
        DB::table('project_user')->insert($projectUsers);

        // Створення задач
        $tasks = [];
        for ($i = 1; $i <= 20; $i++) {
            $tasks[] = [
                'project_id' => rand(1, 6),
                'author_id' => rand(1, 8),
                'assignee_id' => rand(1, 8),
                'title' => "Задача $i",
                'description' => "Опис задачі $i",
                'status' => ['todo', 'in_progress', 'review', 'done'][rand(0, 3)],
                'priority' => ['low', 'medium', 'high', 'urgent'][rand(0, 3)],
                'due_date' => now()->addDays(rand(1, 30)),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('tasks')->insert($tasks);

        // Створення коментарів
        $comments = [];
        for ($i = 1; $i <= 30; $i++) {
            $comments[] = [
                'task_id' => rand(1, 20),
                'author_id' => rand(1, 8),
                'body' => "Коментар $i ",
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('comments')->insert($comments);

        $this->command->info('Базу даних успішно заповнено тестовими данами!');
    }
}
