<?php

use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

// The public portfolio. Anyone can see it.
Route::get('/', [ProjectController::class, 'index'])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

// Signed-out visitors go to login. Signed-in non-owners get 403 Forbidden.
Route::middleware(['auth', 'can:manage-projects'])->group(function () {
    Route::get('projects/manage', [ProjectController::class, 'manage'])->name('projects.manage');
    Route::post('projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::patch('projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
});

require __DIR__.'/settings.php';
