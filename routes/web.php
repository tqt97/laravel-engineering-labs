<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/order-number', \App\Http\Controllers\Labs\OrderNumberBranchDemoController::class)->name('labs.order-number.index');
