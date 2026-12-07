<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CategoryReportController;

Route::get('/', function () {
    return redirect()->route('categories.index');
});

// Route untuk mencetak laporan PDF
Route::get('/categories/report/pdf', [CategoryReportController::class, 'generate'])
    ->name('categories.report');

// CRUD Kategori
Route::resource('categories', CategoryController::class);