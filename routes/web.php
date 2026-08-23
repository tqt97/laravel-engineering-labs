<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/plan-rate-limit', \App\Http\Controllers\Labs\PlanRateLimitBranchDemoController::class)->name('labs.plan-rate-limit.index');
