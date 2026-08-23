<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\PlanRateLimitDemoController;
Route::get('/labs/plan-rate-limit', PlanRateLimitDemoController::class)->name('labs.plan-rate-limit.index');
