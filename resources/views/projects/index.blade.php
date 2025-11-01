@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Проєкти</h2>
</div>

@if($projects && count($projects) > 0)
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($projects as $project)
    <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow">
        <div class="p-6">
            <h3 class="text-xl font-semibold mb-2">{{ $project->name }}</h3>
            <p class="text-gray-600 mb-4">{{ Str::limit($project->description ?? 'Опис відсутній', 100) }}</p>

            <div class="flex justify-between items-center text-sm text-gray-500 mb-4">
                <span>Власник: {{ $project->owner->name ?? 'Невідомо' }}</span>
                <span>Задач: {{ $project->tasks_count ?? 0 }}</span>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex -space-x-2">
                    @if($project->users && $project->users->count() > 0)
                        @foreach($project->users->take(3) as $user)
                        <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white text-xs font-semibold"
                             title="{{ $user->name }}">
                            {{ Str::substr($user->name, 0, 1) }}
                        </div>
                        @endforeach
                        @if($project->users->count() > 3)
                        <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center text-gray-600 text-xs">
                            +{{ $project->users->count() - 3 }}
                        </div>
                        @endif
                    @else
                        <div class="text-sm text-gray-500">Немає учасників</div>
                    @endif
                </div>

                <a href="{{ url('/projects/' . $project->id) }}"
                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm transition-colors">
                    Детальніше
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="bg-white rounded-lg shadow p-6 text-center">
    <p class="text-gray-600">Проєктів не знайдено. Запустіть міграції та сідери.</p>
</div>
@endif
@endsection
