<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/large-export', \App\Http\Controllers\Labs\LargeExportBranchDemoController::class)->name('labs.large-export.index');
