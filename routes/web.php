<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\DataRetentionDemoController;
Route::get('/labs/data-retention', DataRetentionDemoController::class)->name('labs.data-retention.index');
