<?php

use App\Http\Controllers\BackupController;
use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\WorkoutController;
use App\Http\Controllers\WorkoutSetController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/workouts');

Route::resource('workouts', WorkoutController::class)->only(['index', 'store', 'show', 'update', 'destroy']);
Route::post('workouts/{workout}/sets', [WorkoutSetController::class, 'store'])->name('sets.store');
Route::delete('sets/{set}', [WorkoutSetController::class, 'destroy'])->name('sets.destroy');

Route::resource('exercises', ExerciseController::class)->only(['index', 'store', 'destroy']);

Route::get('backup', [BackupController::class, 'index'])->name('backup.index');
Route::get('backup/export', [BackupController::class, 'export'])->name('backup.export');
Route::post('backup/import', [BackupController::class, 'import'])->name('backup.import');
