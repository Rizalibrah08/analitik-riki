<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataUnderstandingController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ImportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/import', [ImportController::class, 'index'])->name('import.index');
Route::post('/import', [ImportController::class, 'store'])->name('import.store');
Route::post('/import/clean', [ImportController::class, 'clean'])->name('import.clean');

Route::get('/data-understanding', [DataUnderstandingController::class, 'index'])->name('data-understanding');

Route::get('/export', [ExportController::class, 'index'])->name('export.index');
Route::get('/export/excel', [ExportController::class, 'excel'])->name('export.excel');
Route::get('/export/pdf', [ExportController::class, 'pdf'])->name('export.pdf');
