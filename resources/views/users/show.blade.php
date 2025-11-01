@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow mb-6">
    <div class="p-6">
        <div class="flex items-center mb-4">
            <div class="w-16 h-16 bg-blue-500 rounded-full flex items-center justify-center text-white text-2xl font-semibold mr-4">
                {{ Str::substr($user->name, 0, 1) }}
            </div>
            <div>
                <h2 class="text-2xl font-bold">{{ $user->name }}</h2>
                <p class="text-gray-600">{{ $user->email }}</p>
            </div>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm text-gray-600">
            <div>
                <span class="font-semibold">ID:</span> {{ $user->id }}
            </div>
            <div>
                <span class="font-semibold">Зареєстровано:</span> {{ $user->created_at->format('d.m.Y') }}
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Проєкти користувача -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b">
            <h3 class="text-lg font-semibold">Проєкти</h3>
        </div>
        <div class="p-6">
            @if($user->ownedProjects && $user->ownedProjects->count() > 0)
            <h4 class="font-semibold mb-2 text-blue-600">Власник проєктів:</h4>
            <ul class="space-y-2 mb-4">
                @foreach($user->ownedProjects as $project)
                <li class="flex justify-between items-center">
                    <span>{{ $project->name }}</span>
                    <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">власник</span>
                </li>
                @endforeach
            </ul>
            @endif

            @if($user->projects && $user->projects->count() > 0)
            <h4 class="font-semibold mb-2 text-green-600">Учасник проєктів:</h4>
            <ul class="space-y-2">
                @foreach($user->projects as $project)
                <li class="flex justify-between items-center">
                    <span>{{ $project->name }}</span>
                    <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">{{ $project->pivot->role }}</span>
                </li>
                @endforeach
            </ul>
            @else
            <p class="text-gray-500 text-center py-4">Користувач не бере участі в жодному проєкті</p>
            @endif
        </div>
    </div>

    <!-- Задачі користувача -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b">
            <h3 class="text-lg font-semibold">Задачі</h3>
        </div>
        <div class="p-6">
            @if($user->tasks && $user->tasks->count() > 0)
            <h4 class="font-semibold mb-2 text-purple-600">Створені задачі:</h4>
            <ul class="space-y-2 mb-4">
                @foreach($user->tasks->take(5) as $task)
                <li class="flex justify-between items-center">
                    <span class="truncate">{{ $task->title }}</span>
                    <span class="text-xs bg-purple-100 text-purple-800 px-2 py-1 rounded">автор</span>
                </li>
                @endforeach
            </ul>
            @endif

            @if($user->assignedTasks && $user->assignedTasks->count() > 0)
            <h4 class="font-semibold mb-2 text-orange-600">Призначені задачі:</h4>
            <ul class="space-y-2">
                @foreach($user->assignedTasks->take(5) as $task)
                <li class="flex justify-between items-center">
                    <span class="truncate">{{ $task->title }}</span>
                    <span class="text-xs bg-orange-100 text-orange-800 px-2 py-1 rounded">{{ $task->status }}</span>
                </li>
                @endforeach
            </ul>
            @else
            <p class="text-gray-500 text-center py-4">Користувачу не призначено жодної задачі</p>
            @endif
        </div>
    </div>
</div>
@endsection
