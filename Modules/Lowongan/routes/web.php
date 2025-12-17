<?php

use App\Http\Controllers\LowonganController;

Route::middleware(['auth'])->group(function () {
    Route::resource('lowongan', LowonganController::class);
});
