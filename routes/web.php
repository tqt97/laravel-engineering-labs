<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\SubscriptionRenewalDemoController;
Route::get('/labs/subscription-renewal', SubscriptionRenewalDemoController::class)->name('labs.subscription-renewal.index');
