<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\StockAlertDemoController;
Route::get('/labs/stock-alert', StockAlertDemoController::class)->name('labs.stock-alert.index');
