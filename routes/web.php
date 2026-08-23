<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/api-retry', \App\Http\Controllers\Labs\ApiRetryBranchDemoController::class)->name('labs.api-retry.index');
