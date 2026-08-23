<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/file-deduplication', \App\Http\Controllers\Labs\FileDeduplicationBranchDemoController::class)->name('labs.file-deduplication.index');
