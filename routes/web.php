<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/pricing', \App\Http\Controllers\Labs\PricingBranchDemoController::class)->name('labs.pricing.index');
