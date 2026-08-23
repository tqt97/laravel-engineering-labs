<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/booking', \App\Http\Controllers\Labs\BookingBranchDemoController::class)->name('labs.booking.index');
