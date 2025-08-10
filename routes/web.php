<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/equipment-management', [AdminController::class, 'equipmentManagement'])->name('admin.equipment-management');
    Route::get('/computer-labs', [AdminController::class, 'computerLabs'])->name('admin.computer-labs');
    Route::get('/equipment-reports', [AdminController::class, 'equipmentReports'])->name('admin.equipment-reports');
});
