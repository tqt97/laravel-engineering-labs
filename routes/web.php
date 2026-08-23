<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\ZeroDowntimeMigrationDemoController;
Route::get('/labs/zero-downtime-migration', ZeroDowntimeMigrationDemoController::class)->name('labs.zero-downtime-migration.index');
