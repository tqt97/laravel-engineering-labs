<?php

use App\Http\Controllers\Labs\UserOnboardingDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/user-onboarding');
Route::get('/labs/user-onboarding', UserOnboardingDemoController::class)->name('labs.user-onboarding.index');
