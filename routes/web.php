<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\DashboardController;

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Auth Routes (Laravel Breeze-style manual)
Route::get('/login',  [App\Http\Controllers\Auth\LoginController::class, 'showForm'])->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login.post');
Route::post('/logout',[App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

// Authenticated routes
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Projects — Admin only for create/store/destroy
    Route::resource('projects', ProjectController::class)->except(['show']);

    // Tasks — Manager for create/store; User for update status
    Route::resource('tasks', TaskController::class)->except(['show']);

    // User-only: update task status
    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.updateStatus');
});
