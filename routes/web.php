<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\TodoController as AdminTodoController;
use App\Http\Controllers\Admin\TokenController as AdminTokenController;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('todos.index')
        : redirect()->route('login');
})->name('home');

Route::get('/dashboard', function () {
    return redirect()->route('todos.index');
})->middleware(['auth', 'verified'])->name('dashboard');

//portal todo list 
Route::middleware(['auth'])->group(function () {

    // ✅ Todo routes (no show page)
    Route::patch('todos/{todo}/toggle', [TodoController::class, 'toggle'])->name('todos.toggle');
    Route::resource('todos', TodoController::class)->except(['show']);

    // ✅ Profile routes (Breeze default)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


//merchant todo list
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/analytics', [AdminDashboardController::class, 'analytics'])->name('analytics');

        // Users
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/toggle-admin', [AdminUserController::class, 'toggleAdmin'])->name('users.toggle_admin');

        // Todos (all users)
        Route::get('/todos', [AdminTodoController::class, 'index'])->name('todos.index');
        Route::patch('/todos/{todo}/toggle', [AdminTodoController::class, 'toggle'])->name('todos.toggle');
        Route::delete('/todos/{todo}', [AdminTodoController::class, 'destroy'])->name('todos.destroy');

        // Tokens (logout/revoke device token)
        Route::delete('/tokens/{token}', [AdminTokenController::class, 'revoke'])->name('tokens.revoke');
    });

require __DIR__ . '/auth.php';