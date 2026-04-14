<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Tag;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function create(Project $project)
    {
        $tags = Tag::all();
        return view('tasks.create', compact('project', 'tags'));
    }

    public function store(Request $request, Project $project)
    {
        if ($project->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:todo,in_progress,done',
            'tags'        => 'nullable|array',
            'tags.*'      => 'exists:tags,id',
        ]);

        $task = $project->tasks()->create([
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'status'      => $validated['status'],
        ]);

        if (!empty($validated['tags'])) {
            $task->tags()->attach($validated['tags']);
        }

        return redirect()->route('projects.show', $project)
            ->with('success', 'Tâche créée.');
    }

    public function edit(Project $project, Task $task)
    {
        $tags = Tag::all();
        return view('tasks.edit', compact('project', 'task', 'tags'));
    }

    public function update(Request $request, Project $project, Task $task)
    {
        if ($project->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:todo,in_progress,done',
            'tags'        => 'nullable|array',
            'tags.*'      => 'exists:tags,id',
        ]);

        $task->update([
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'status'      => $validated['status'],
        ]);

        $task->tags()->sync($validated['tags'] ?? []);

        return redirect()->route('projects.show', $project)
            ->with('success', 'Tâche modifiée.');
    }

    public function destroy(Project $project, Task $task)
    {
        if ($project->user_id !== auth()->id()) {
            abort(403);
        }

        $task->delete();

        return redirect()->route('projects.show', $project)
            ->with('success', 'Tâche supprimée.');
    }
}
