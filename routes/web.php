<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\ShippingFeeDemoController;
Route::get('/labs/shipping-fee', ShippingFeeDemoController::class)->name('labs.shipping-fee.index');
