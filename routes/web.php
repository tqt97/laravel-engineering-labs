<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/subscription-renewal', \App\Http\Controllers\Labs\SubscriptionRenewalBranchDemoController::class)->name('labs.subscription-renewal.index');
