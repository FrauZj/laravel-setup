@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Користувачі</h2>
</div>

@if($users && count($users) > 0)
<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ім'я</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Проєкти</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Задачі</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Дії</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($users as $user)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->id }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white text-sm font-semibold mr-3">
                            {{ Str::substr($user->name, 0, 1) }}
                        </div>
                        <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->email }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">
                        {{ $user->owned_projects_count ?? 0 }} власник
                    </span>
                    <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded ml-1">
                        {{ $user->projects_count ?? 0 }} учасник
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    <span class="bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded">
                        {{ $user->tasks_count ?? 0 }} створено
                    </span>
                    <span class="bg-orange-100 text-orange-800 text-xs px-2 py-1 rounded ml-1">
                        {{ $user->assigned_tasks_count ?? 0 }} призначено
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <a href="{{ url('/users/' . $user->id) }}"
                       class="text-blue-600 hover:text-blue-900 mr-3">Перегляд</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@else
<div class="bg-white rounded-lg shadow p-6 text-center">
    <p class="text-gray-600">Користувачів не знайдено. Запустіть міграції та сідери.</p>
</div>
@endif
@endsection
