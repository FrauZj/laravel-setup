@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow mb-6">
    <div class="p-6">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $task->title }}</h1>
                <div class="flex items-center space-x-4 mt-2">
                    <span class="inline-block px-3 py-1 text-sm font-semibold rounded
                        {{ $task->status === 'done' ? 'bg-green-100 text-green-800' :
                           ($task->status === 'in_progress' ? 'bg-yellow-100 text-yellow-800' :
                           ($task->status === 'review' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800')) }}">
                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                    </span>
                    <span class="inline-block px-3 py-1 text-sm font-semibold rounded
                        {{ $task->priority === 'high' ? 'bg-red-100 text-red-800' :
                           ($task->priority === 'medium' ? 'bg-yellow-100 text-yellow-800' :
                           ($task->priority === 'urgent' ? 'bg-purple-100 text-purple-800' : 'bg-green-100 text-green-800')) }}">
                        {{ $task->priority }}
                    </span>
                    @if($task->due_date)
                    <span class="text-sm text-gray-600">
                        📅 Термін: {{ $task->due_date->format('d.m.Y') }}
                    </span>
                    @endif
                </div>
            </div>
            <a href="{{ url('/tasks') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded text-sm">
                Назад до списку
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <h3 class="text-lg font-semibold mb-2">Опис задачі</h3>
                <p class="text-gray-700 bg-gray-50 p-4 rounded-lg">
                    {{ $task->description ?? 'Опис відсутній' }}
                </p>
            </div>

            <div>
                <h3 class="text-lg font-semibold mb-2">Деталі</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Проєкт:</span>
                        <span class="font-semibold">{{ $task->project->name ?? 'Невідомо' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Автор:</span>
                        <span class="font-semibold">{{ $task->author->name ?? 'Невідомо' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Виконавець:</span>
                        <span class="font-semibold">{{ $task->assignee->name ?? 'Не призначено' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Створено:</span>
                        <span class="font-semibold">{{ $task->created_at->format('d.m.Y H:i') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Оновлено:</span>
                        <span class="font-semibold">{{ $task->updated_at->format('d.m.Y H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Коментарі -->
<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b">
        <h3 class="text-lg font-semibold">Коментарі ({{ $task->comments->count() }})</h3>
    </div>

    <div class="p-6">
        @if($task->comments && $task->comments->count() > 0)
            <div class="space-y-4">
                @foreach($task->comments as $comment)
                <div class="border-b pb-4 last:border-b-0 last:pb-0">
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white text-sm font-semibold mr-3">
                                {{ Str::substr($comment->author->name, 0, 1) }}
                            </div>
                            <div>
                                <span class="font-semibold">{{ $comment->author->name }}</span>
                                <span class="text-sm text-gray-500 ml-2">{{ $comment->created_at->format('d.m.Y H:i') }}</span>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-700 ml-11">{{ $comment->body }}</p>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <p class="text-gray-500">Ще немає коментарів до цієї задачі</p>
            </div>
        @endif
    </div>
</div>
@endsection
