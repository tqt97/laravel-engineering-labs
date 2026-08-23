<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\CheckoutDemoController;
Route::get('/labs/checkout', CheckoutDemoController::class)->name('labs.checkout.index');
