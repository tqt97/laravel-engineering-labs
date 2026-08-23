<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/user-onboarding', \App\Http\Controllers\Labs\UserOnboardingBranchDemoController::class)->name('labs.user-onboarding.index');
