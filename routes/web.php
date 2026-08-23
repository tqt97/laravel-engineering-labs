<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/high-scale', \App\Http\Controllers\Labs\HighScaleBranchDemoController::class)->name('labs.high-scale.index');
