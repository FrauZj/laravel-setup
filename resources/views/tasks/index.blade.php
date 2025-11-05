@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Задачі</h2>
</div>

<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b">
        <h3 class="text-lg font-semibold">Всі задачі</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Задача</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Проєкт</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Статус</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Пріоритет</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Виконавець</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Термін</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($tasks as $task)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <a href="{{ route('tasks.show', $task) }}" class="font-semibold text-blue-600 hover:text-blue-800">
                            {{ $task->title }}
                        </a>
                        <p class="text-sm text-gray-600 mt-1">{{ Str::limit($task->description, 50) }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">
                            {{ $task->project->name ?? 'Без проєкту' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-block px-2 py-1 text-xs font-semibold rounded
                            {{ $task->status === 'done' ? 'bg-green-100 text-green-800' :
                               ($task->status === 'in_progress' ? 'bg-yellow-100 text-yellow-800' :
                               'bg-gray-100 text-gray-800') }}">
                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-block px-2 py-1 text-xs font-semibold rounded
                            {{ $task->priority === 'high' ? 'bg-red-100 text-red-800' :
                               ($task->priority === 'medium' ? 'bg-yellow-100 text-yellow-800' :
                               'bg-green-100 text-green-800') }}">
                            {{ $task->priority }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        {{ $task->assignee->name ?? 'Не призначено' }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $task->due_date?->format('d.m.Y') ?? 'Не встановлено' }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
