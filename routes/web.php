<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\OrderNumberDemoController;
Route::get('/labs/order-number', OrderNumberDemoController::class)->name('labs.order-number.index');
