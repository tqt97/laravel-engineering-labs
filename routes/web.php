<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\SchedulerCoordinationDemoController;
Route::get('/labs/scheduler-coordination', SchedulerCoordinationDemoController::class)->name('labs.scheduler-coordination.index');
