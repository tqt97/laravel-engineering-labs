<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/password-otp', \App\Http\Controllers\Labs\PasswordOtpBranchDemoController::class)->name('labs.password-otp.index');
