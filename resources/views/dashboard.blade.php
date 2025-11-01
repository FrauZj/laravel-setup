@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Ласкаво просимо до TaskFlow+</h1>
    <p class="text-gray-600 mt-2">Система управління проектами та задачами</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-700">Користувачі</h3>
        <p class="text-3xl font-bold text-blue-600">{{ $stats['users_count'] ?? 0 }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-700">Проєкти</h3>
        <p class="text-3xl font-bold text-green-600">{{ $stats['projects_count'] ?? 0 }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-700">Задачі</h3>
        <p class="text-3xl font-bold text-purple-600">{{ $stats['tasks_count'] ?? 0 }}</p>
    </div>
</div>

@if(isset($stats['recent_tasks']) && count($stats['recent_tasks']) > 0)
<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b">
        <h2 class="text-xl font-semibold">Останні задачі</h2>
    </div>
    <div class="p-6">
        @foreach($stats['recent_tasks'] as $task)
        <div class="border-b py-3 last:border-b-0">
            <div class="flex justify-between items-center">
                <div>
                    <h4 class="font-semibold">{{ $task->title }}</h4>
                    <p class="text-sm text-gray-600">Проєкт: {{ $task->project->name ?? 'Невідомо' }}</p>
                    <p class="text-sm text-gray-600">Виконавець: {{ $task->assignee->name ?? 'Не призначено' }}</p>
                </div>
                <div class="text-right">
                    <span class="inline-block px-2 py-1 text-xs font-semibold rounded
                        {{ $task->status === 'done' ? 'bg-green-100 text-green-800' :
                           ($task->status === 'in_progress' ? 'bg-yellow-100 text-yellow-800' :
                           'bg-gray-100 text-gray-800') }}">
                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                    </span>
                    <p class="text-sm text-gray-600 mt-1">{{ $task->due_date?->format('d.m.Y') ?? 'Не встановлено' }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@else
<div class="bg-white rounded-lg shadow p-6 text-center">
    <p class="text-gray-600">Немає даних для відображення. Запустіть міграції та сідери.</p>
</div>
@endif
@endsection
