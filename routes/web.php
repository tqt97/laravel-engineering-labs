<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/data-retention', \App\Http\Controllers\Labs\DataRetentionBranchDemoController::class)->name('labs.data-retention.index');
