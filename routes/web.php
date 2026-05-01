<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductImportController;



Route::get('/', [ProductImportController::class, 'index'])->name('import.form');
Route::post('/import', [ProductImportController::class, 'import'])->name('import.process');
Route::get('/import-status', [ProductImportController::class, 'status'])->name('import.status');



