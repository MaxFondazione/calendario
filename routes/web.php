<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\AdminScheduleController;
use App\Http\Controllers\UserScheduleController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Test singolo per middleware admin
    Route::get('/test-admin', function () {
        return 'Middleware admin funziona!';
    })->middleware(AdminMiddleware::class);

    // Rotte solo per admin
    Route::middleware(AdminMiddleware::class)->group(function () {
        Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users');

        // Rotta toggle admin (attiva/disattiva ruolo admin)
        Route::post('/admin/users/{user}/toggle-admin', [UserController::class, 'toggleAdmin'])->name('admin.toggleAdmin');
    });

    // Rotta per il tasto elimina account in dashboard
    Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])->name('admin.destroy');
});

// Rotte protette per ADMIN
Route::middleware(['auth', AdminMiddleware::class])->group(function () {
    Route::get('/admin/schedule', [AdminScheduleController::class, 'index'])->name('admin.schedule');
    Route::post('/admin/schedule/save', [AdminScheduleController::class, 'save'])->name('admin.schedule.save');
});

// Rotta pubblica accessibile anche senza login
Route::get('/user/schedule', [UserScheduleController::class, 'index'])->name('user.schedule');

require __DIR__.'/auth.php';