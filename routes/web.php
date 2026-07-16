<?php
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TaskController::class, 'index'])->name('tasks.index');
Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
// get id for task to archive, then call the archive method in the controller
Route::patch('/tasks/{task}/archive', [TaskController::class, 'archive'])->name('tasks.archive');
//gets routes to edit the task, then calls the edit method in the controller
Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');

Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
Route::post('/tasks/reorder', [TaskController::class, 'reorder'])
    ->name('tasks.reorder');