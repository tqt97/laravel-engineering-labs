<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/stock-alert', \App\Http\Controllers\Labs\StockAlertBranchDemoController::class)->name('labs.stock-alert.index');
