@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-[#f0f0f0] mb-6">Modifier le projet</h1>

    <div class="bg-[#1a1a1a] border border-[#2a2a2a] rounded-md p-6">
        <form method="POST" action="{{ route('projects.update', $project) }}">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label class="block text-sm font-medium text-[#d0d0d0] mb-1.5">Nom</label>
                <input type="text" name="name" value="{{ old('name', $project->name) }}"
                    class="w-full bg-[#111111] border border-[#2a2a2a] rounded-md px-3 py-2 text-[#f0f0f0] text-sm placeholder-[#555555] focus:outline-none focus:border-indigo-500 transition">
                @error('name')
                    <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-[#d0d0d0] mb-1.5">Description</label>
                <textarea name="description" rows="4"
                    class="w-full bg-[#111111] border border-[#2a2a2a] rounded-md px-3 py-2 text-[#f0f0f0] text-sm placeholder-[#555555] focus:outline-none focus:border-indigo-500 transition">{{ old('description', $project->description) }}</textarea>
                @error('description')
                    <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex items-center gap-4">
                <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-md text-sm font-medium transition">
                    Enregistrer
                </button>
                <a href="{{ route('projects.index') }}" class="text-sm text-[#888888] hover:text-[#f0f0f0] transition">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
