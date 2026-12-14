<?php

use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PerabotController;
use Illuminate\Support\Facades\Route;

// ---------- Frontend (publik, tanpa login) ----------
Route::get('/', [HomeController::class, 'index'])->name('home');

// ---------- Autentikasi ----------
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ---------- Backend (wajib login) ----------
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('perabot/export-pdf', [PerabotController::class, 'exportPdf'])->name('perabot.pdf');
    Route::resource('perabot', PerabotController::class)->except('show');

    Route::get('tentang', [AboutController::class, 'edit'])->name('about.edit');
    Route::put('tentang', [AboutController::class, 'update'])->name('about.update');
});
