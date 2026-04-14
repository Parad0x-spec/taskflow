@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-[#f0f0f0]">Mes Projets</h1>
            <p class="text-sm text-[#888888] mt-1">{{ $projects->count() }} projet(s) au total</p>
        </div>
        <a href="{{ route('projects.create') }}"
           class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-md text-sm font-medium transition">
            + Nouveau projet
        </a>
    </div>

    @if(session('success'))
        <div class="bg-[#065f46] border border-emerald-800 text-emerald-300 px-4 py-3 rounded-md mb-6 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @forelse($projects as $project)
        @php
            $taskCount = $project->tasks->count();
            $doneCount = $project->tasks->where('status', 'done')->count();
            $inProgCount = $project->tasks->where('status', 'in_progress')->count();
        @endphp
        <div class="bg-[#1a1a1a] border border-[#2a2a2a] rounded-md p-5 mb-3 hover:border-[#3a3a3a] transition">
            <div class="flex justify-between items-start">
                <div class="flex-1 min-w-0 mr-4">
                    <a href="{{ route('projects.show', $project) }}"
                       class="text-base font-semibold text-indigo-400 hover:text-indigo-300">
                        {{ $project->name }}
                    </a>
                    <p class="text-sm text-[#888888] mt-1">{{ $project->description }}</p>

                    <div class="flex items-center gap-3 mt-3">
                        <span class="text-xs text-[#666666]">{{ $taskCount }} tâche(s)</span>
                        @if($inProgCount > 0)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-[#4338ca] text-indigo-200">
                                {{ $inProgCount }} en cours
                            </span>
                        @endif
                        @if($taskCount > 0)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-[#065f46] text-emerald-300">
                                {{ $doneCount }} terminée(s)
                            </span>
                        @endif
                    </div>
                </div>
                <div class="flex gap-4 shrink-0">
                    <a href="{{ route('projects.edit', $project) }}"
                       class="text-sm text-[#888888] hover:text-[#f0f0f0] transition">Modifier</a>
                    <form method="POST" action="{{ route('projects.destroy', $project) }}"
                          onsubmit="return confirm('Supprimer ce projet et toutes ses tâches ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-red-500 hover:text-red-400 transition">Supprimer</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-[#1a1a1a] border border-[#2a2a2a] rounded-md p-12 text-center">
            <p class="text-[#888888] text-sm">Aucun projet pour l'instant.</p>
            <a href="{{ route('projects.create') }}" class="mt-3 inline-block text-sm text-indigo-400 hover:text-indigo-300">
                Créer votre premier projet →
            </a>
        </div>
    @endforelse
</div>
@endsection
