@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow mb-6">
    <div class="p-6">
        <h2 class="text-2xl font-bold mb-2">{{ $project->name }}</h2>
        <p class="text-gray-600 mb-4">{{ $project->description ?? 'Опис відсутній' }}</p>
        <div class="flex items-center text-sm text-gray-500">
            <span class="mr-4">Власник: <strong>{{ $project->owner->name ?? 'Невідомо' }}</strong></span>
            <span>Учасників: <strong>{{ $project->users_count ?? 0 }}</strong></span>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-xl font-semibold mb-4">Інформація про проект</h3>
    <p>ID: {{ $project->id }}</p>
    <p>Створено: {{ $project->created_at->format('d.m.Y H:i') }}</p>
</div>
@endsection
