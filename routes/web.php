<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/bulk-action', \App\Http\Controllers\Labs\BulkActionBranchDemoController::class)->name('labs.bulk-action.index');
