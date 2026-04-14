@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-2">
        <h1 class="text-2xl font-bold text-[#f0f0f0]">{{ $project->name }}</h1>
        <a href="{{ route('projects.tasks.create', $project) }}"
           class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-md text-sm font-medium transition">
            + Nouvelle tâche
        </a>
    </div>

    <p class="text-[#888888] mb-6 text-sm">{{ $project->description }}</p>

    @if(session('success'))
        <div class="bg-[#065f46] border border-emerald-800 text-emerald-300 px-4 py-3 rounded-md mb-6 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @forelse($tasks as $task)
        <div class="bg-[#1a1a1a] border border-[#2a2a2a] rounded-md p-4 mb-3 hover:border-[#3a3a3a] transition">
            <div class="flex justify-between items-start">
                <div class="flex-1 min-w-0 mr-4">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="font-medium text-[#f0f0f0]">{{ $task->title }}</span>
                        @php
                            $badge = match($task->status) {
                                'todo'        => 'bg-[#374151] text-gray-300',
                                'in_progress' => 'bg-[#4338ca] text-indigo-200',
                                'done'        => 'bg-[#065f46] text-emerald-300',
                                default       => 'bg-[#374151] text-gray-300',
                            };
                            $label = match($task->status) {
                                'todo'        => 'À faire',
                                'in_progress' => 'En cours',
                                'done'        => 'Terminé',
                                default       => $task->status,
                            };
                        @endphp
                        <span class="text-xs font-medium px-2 py-0.5 rounded-full {{ $badge }}">{{ $label }}</span>
                    </div>
                    <div class="mt-2 flex flex-wrap gap-1">
                        @foreach($task->tags as $tag)
                            <span class="text-xs bg-[#1e1b4b] text-indigo-300 border border-indigo-900 px-2 py-0.5 rounded-full">{{ $tag->name }}</span>
                        @endforeach
                    </div>
                </div>
                <div class="flex gap-4 shrink-0">
                    <a href="{{ route('projects.tasks.edit', [$project, $task]) }}"
                       class="text-sm text-[#888888] hover:text-[#f0f0f0] transition">Modifier</a>
                    <form method="POST" action="{{ route('projects.tasks.destroy', [$project, $task]) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-red-500 hover:text-red-400 transition">Supprimer</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-[#1a1a1a] border border-[#2a2a2a] rounded-md p-10 text-center">
            <p class="text-[#888888] text-sm">Aucune tâche pour ce projet.</p>
        </div>
    @endforelse

    <a href="{{ route('projects.index') }}" class="text-[#888888] hover:text-[#f0f0f0] mt-6 inline-block text-sm transition">← Retour aux projets</a>
</div>
@endsection
