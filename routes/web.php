<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\UserOnboardingDemoController;
Route::get('/labs/user-onboarding', UserOnboardingDemoController::class)->name('labs.user-onboarding.index');
