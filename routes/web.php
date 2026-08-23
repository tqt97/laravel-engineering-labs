<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/email-verification', \App\Http\Controllers\Labs\EmailVerificationBranchDemoController::class)->name('labs.email-verification.index');
