<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/order-workflow', \App\Http\Controllers\Labs\OrderWorkflowBranchDemoController::class)->name('labs.order-workflow.index');
