<?php

use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PerabotController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Frontend (publik, tanpa login)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/
Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'login')->name('login.process');
    Route::post('/logout', 'logout')->name('logout')->middleware('auth');
});

/*
|--------------------------------------------------------------------------
| Backend (wajib login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    // Dashboard: bisa diakses admin dan user
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Data perabot: user hanya boleh melihat daftar
    Route::get('perabot', [PerabotController::class, 'index'])->name('perabot.index');

    // Khusus admin: kelola data
    Route::middleware('role:admin')->group(function () {
        Route::get('perabot/export-pdf', [PerabotController::class, 'exportPdf'])->name('perabot.pdf');
        Route::resource('perabot', PerabotController::class)->except(['index', 'show']);

        Route::get('tentang', [AboutController::class, 'edit'])->name('about.edit');
        Route::put('tentang', [AboutController::class, 'update'])->name('about.update');
    });
});
