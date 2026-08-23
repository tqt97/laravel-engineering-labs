<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\OrderEventsDemoController;
Route::get('/labs/order-events', OrderEventsDemoController::class)->name('labs.order-events.index');
