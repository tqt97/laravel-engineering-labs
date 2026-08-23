<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\PricingDemoController;
Route::get('/labs/pricing', PricingDemoController::class)->name('labs.pricing.index');
