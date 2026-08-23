<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\PaymentDemoController;
Route::get('/labs/payment', PaymentDemoController::class)->name('labs.payment.index');
