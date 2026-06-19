<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SalesReportController;

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Area Admin
Route::middleware('auth')->group(function () {
    Route::redirect('/', '/dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Import
    Route::post('/import', [SalesReportController::class, 'import'])->name('import');

    // Delete & Reset
    Route::delete('/destroy-data', [SalesReportController::class, 'destroy'])->name('destroy.data');
    Route::delete('/delete-by-file', [SalesReportController::class, 'deleteByFile'])->name('delete.by.file');
    Route::get('/upload-history', [SalesReportController::class, 'getUploadHistory'])->name('upload.history');
});
