<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/shipping-fee', \App\Http\Controllers\Labs\ShippingFeeBranchDemoController::class)->name('labs.shipping-fee.index');
