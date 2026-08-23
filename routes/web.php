<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\PasswordOtpDemoController;
Route::get('/labs/password-otp', PasswordOtpDemoController::class)->name('labs.password-otp.index');
