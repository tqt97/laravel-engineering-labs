<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/zero-downtime-migration', \App\Http\Controllers\Labs\ZeroDowntimeMigrationBranchDemoController::class)->name('labs.zero-downtime-migration.index');
