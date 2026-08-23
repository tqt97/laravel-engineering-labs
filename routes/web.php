<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/soft-delete-lifecycle', \App\Http\Controllers\Labs\SoftDeleteLifecycleBranchDemoController::class)->name('labs.soft-delete-lifecycle.index');
