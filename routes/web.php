<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\OrderWorkflowDemoController;
Route::get('/labs/order-workflow', OrderWorkflowDemoController::class)->name('labs.order-workflow.index');
