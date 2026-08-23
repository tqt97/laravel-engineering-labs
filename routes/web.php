<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/payment', \App\Http\Controllers\Labs\PaymentBranchDemoController::class)->name('labs.payment.index');
