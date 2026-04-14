@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-[#f0f0f0]">Bonjour, {{ auth()->user()->name }}</h1>
        <p class="text-[#888888] mt-1">Voici un résumé de vos activités en cours.</p>
    </div>

    {{-- Stats cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-[#1a1a1a] rounded-md border border-[#2a2a2a] p-6">
            <p class="text-xs font-medium text-[#888888] uppercase tracking-widest">Projets</p>
            <p class="mt-3 text-4xl font-bold text-[#f0f0f0]">{{ $projects->count() }}</p>
            <a href="{{ route('projects.index') }}" class="mt-3 inline-block text-sm text-indigo-400 hover:text-indigo-300">Voir tous →</a>
        </div>

        <div class="bg-[#1a1a1a] rounded-md border border-[#2a2a2a] p-6">
            <p class="text-xs font-medium text-[#888888] uppercase tracking-widest">Tâches totales</p>
            <p class="mt-3 text-4xl font-bold text-[#f0f0f0]">{{ $totalTasks }}</p>
            <p class="mt-3 text-sm text-[#666666]">Toutes les tâches confondues</p>
        </div>

        <div class="bg-[#1a1a1a] rounded-md border border-indigo-900 p-6">
            <p class="text-xs font-medium text-indigo-400 uppercase tracking-widest">En cours</p>
            <p class="mt-3 text-4xl font-bold text-indigo-400">{{ $inProgressTasks }}</p>
            <p class="mt-3 text-sm text-[#666666]">{{ $doneTasks }} tâche(s) terminée(s)</p>
        </div>
    </div>

    {{-- Barre de progression globale --}}
    @if($totalTasks > 0)
    <div class="bg-[#1a1a1a] rounded-md border border-[#2a2a2a] p-6 mb-8">
        <div class="flex justify-between items-center mb-3">
            <p class="text-sm font-medium text-[#d0d0d0]">Progression globale</p>
            <span class="text-sm text-[#888888]">{{ $doneTasks }} / {{ $totalTasks }} tâches terminées</span>
        </div>
        <div class="w-full bg-[#2a2a2a] rounded-full h-1.5">
            <div class="bg-indigo-500 h-1.5 rounded-full"
                 style="width: {{ round(($doneTasks / $totalTasks) * 100) }}%"></div>
        </div>
        <p class="text-xs text-[#666666] mt-2">{{ round(($doneTasks / $totalTasks) * 100) }}% accompli</p>
    </div>
    @endif

    {{-- Liste des projets avec avancement --}}
    <div class="bg-[#1a1a1a] rounded-md border border-[#2a2a2a]">
        <div class="px-6 py-4 border-b border-[#2a2a2a] flex justify-between items-center">
            <h2 class="text-sm font-semibold text-[#f0f0f0] uppercase tracking-widest">Mes projets</h2>
            <a href="{{ route('projects.create') }}"
               class="text-sm bg-indigo-600 text-white px-3 py-1.5 rounded-md hover:bg-indigo-500 transition">
                + Nouveau projet
            </a>
        </div>

        @forelse($projects as $project)
        <div class="px-6 py-4 border-b border-[#2a2a2a] last:border-0 hover:bg-[#161616] transition">
            <div class="flex items-center justify-between">
                <div class="flex-1 min-w-0">
                    <a href="{{ route('projects.show', $project) }}"
                       class="text-sm font-semibold text-indigo-400 hover:text-indigo-300 truncate block">
                        {{ $project->name }}
                    </a>
                    <p class="text-xs text-[#666666] mt-0.5 truncate">{{ $project->description }}</p>
                </div>
                <div class="ml-6 flex items-center gap-3 shrink-0">
                    <span class="text-xs text-[#666666]">{{ $project->tasks_count }} tâche(s)</span>
                    @if($project->in_progress_count > 0)
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-[#4338ca] text-indigo-200">
                            {{ $project->in_progress_count }} en cours
                        </span>
                    @elseif($project->tasks_count > 0 && $project->done_count === $project->tasks_count)
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-[#065f46] text-emerald-300">
                            Terminé
                        </span>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="px-6 py-10 text-center">
            <p class="text-sm text-[#888888]">Aucun projet pour l'instant.</p>
            <a href="{{ route('projects.create') }}" class="mt-2 inline-block text-sm text-indigo-400 hover:text-indigo-300">
                Créer votre premier projet →
            </a>
        </div>
        @endforelse
    </div>

</div>
@endsection
