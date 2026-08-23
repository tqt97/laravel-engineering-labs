<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/order-events', \App\Http\Controllers\Labs\OrderEventsBranchDemoController::class)->name('labs.order-events.index');
