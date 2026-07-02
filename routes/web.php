<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;


Route::get('/', function () {
    return redirect()->route('products.index');
});

Route::resource('products', ProductController::class);


Route::get('/report/monthly-pdf', [ReportController::class, 'pdf'])
    ->name('report.pdf');