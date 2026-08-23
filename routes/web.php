<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/approval', \App\Http\Controllers\Labs\ApprovalBranchDemoController::class)->name('labs.approval.index');
