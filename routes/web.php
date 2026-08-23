<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/checkout', \App\Http\Controllers\Labs\CheckoutBranchDemoController::class)->name('labs.checkout.index');
