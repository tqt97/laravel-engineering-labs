<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/feature-flag', \App\Http\Controllers\Labs\FeatureFlagBranchDemoController::class)->name('labs.feature-flag.index');
