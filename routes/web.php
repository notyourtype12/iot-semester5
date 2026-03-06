<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\PythonController;

/*
|--------------------------------------------------------------------------
| AUTH (TANPA PREFIX)
|--------------------------------------------------------------------------
*/
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login.index');
// Form login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.index');

// Proses login
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

/*
|--------------------------------------------------------------------------
| ADMIN AREA (PAKAI PREFIX + MIDDLEWARE AUTH)
|--------------------------------------------------------------------------
*/

Route::middleware(['admin.auth'])->prefix('admin')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/realtime-total', [DashboardController::class, 'realtimeTotal']);

    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // History
    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
    Route::get('/history/{id_history}/delete', [HistoryController::class, 'destroy'])->name('history.destroy');

    // Python Control
    Route::get('/run-python', [PythonController::class, 'run'])->name('run.python');
    Route::get('/stop-python', [PythonController::class, 'stop'])->name('stop.python');

    // Ambil nama user login (opsional AJAX)
    Route::get('/get-nama-user', [AuthController::class, 'getNama'])->name('user.nama');

    // Logout
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
});
