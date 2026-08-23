<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\EmailVerificationDemoController;
Route::get('/labs/email-verification', EmailVerificationDemoController::class)->name('labs.email-verification.index');
