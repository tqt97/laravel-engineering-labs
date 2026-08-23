<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/api-versioning', \App\Http\Controllers\Labs\ApiVersioningBranchDemoController::class)->name('labs.api-versioning.index');
