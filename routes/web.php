<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use Modules\Lowongan\App\Http\Controllers\LowonganController;


Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::resource('lowongan', LowonganController::class);
});

require __DIR__.'/auth.php';
