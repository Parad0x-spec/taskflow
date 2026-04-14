<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    $projects = $user->projects()->withCount(['tasks', 'tasks as todo_count' => fn($q) => $q->where('status', 'todo'), 'tasks as in_progress_count' => fn($q) => $q->where('status', 'in_progress'), 'tasks as done_count' => fn($q) => $q->where('status', 'done')])->get();

    $totalTasks     = $projects->sum('tasks_count');
    $inProgressTasks = $projects->sum('in_progress_count');
    $doneTasks      = $projects->sum('done_count');

    return view('dashboard', compact('projects', 'totalTasks', 'inProgressTasks', 'doneTasks'));
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('projects', ProjectController::class);
    Route::resource('projects.tasks', TaskController::class);
});

require __DIR__.'/auth.php';
