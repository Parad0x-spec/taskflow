@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-[#f0f0f0] mb-1">Modifier la tâche</h1>
    <p class="text-sm text-[#888888] mb-6">{{ $project->name }}</p>

    <div class="bg-[#1a1a1a] border border-[#2a2a2a] rounded-md p-6">
        <form method="POST" action="{{ route('projects.tasks.update', [$project, $task]) }}">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label class="block text-sm font-medium text-[#d0d0d0] mb-1.5">Titre</label>
                <input type="text" name="title" value="{{ old('title', $task->title) }}"
                    class="w-full bg-[#111111] border border-[#2a2a2a] rounded-md px-3 py-2 text-[#f0f0f0] text-sm placeholder-[#555555] focus:outline-none focus:border-indigo-500 transition">
                @error('title')
                    <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-[#d0d0d0] mb-1.5">Description</label>
                <textarea name="description" rows="3"
                    class="w-full bg-[#111111] border border-[#2a2a2a] rounded-md px-3 py-2 text-[#f0f0f0] text-sm placeholder-[#555555] focus:outline-none focus:border-indigo-500 transition">{{ old('description', $task->description) }}</textarea>
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-[#d0d0d0] mb-1.5">Statut</label>
                <select name="status"
                    class="w-full bg-[#111111] border border-[#2a2a2a] rounded-md px-3 py-2 text-[#f0f0f0] text-sm focus:outline-none focus:border-indigo-500 transition">
                    <option value="todo" {{ old('status', $task->status) == 'todo' ? 'selected' : '' }} class="bg-[#111111]">À faire</option>
                    <option value="in_progress" {{ old('status', $task->status) == 'in_progress' ? 'selected' : '' }} class="bg-[#111111]">En cours</option>
                    <option value="done" {{ old('status', $task->status) == 'done' ? 'selected' : '' }} class="bg-[#111111]">Terminé</option>
                </select>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-[#d0d0d0] mb-2">Tags</label>
                <div class="flex flex-wrap gap-2">
                    @foreach($tags as $tag)
                        <label class="inline-flex items-center gap-1.5 cursor-pointer">
                            <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                {{ in_array($tag->id, old('tags', $task->tags->pluck('id')->toArray())) ? 'checked' : '' }}
                                class="accent-indigo-500">
                            <span class="text-sm text-[#d0d0d0]">{{ $tag->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center gap-4">
                <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-md text-sm font-medium transition">
                    Enregistrer
                </button>
                <a href="{{ route('projects.show', $project) }}" class="text-sm text-[#888888] hover:text-[#f0f0f0] transition">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
