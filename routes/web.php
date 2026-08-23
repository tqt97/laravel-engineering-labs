<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/cache', \App\Http\Controllers\Labs\CacheBranchDemoController::class)->name('labs.cache.index');
