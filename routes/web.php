<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/scheduler-coordination', \App\Http\Controllers\Labs\SchedulerCoordinationBranchDemoController::class)->name('labs.scheduler-coordination.index');
