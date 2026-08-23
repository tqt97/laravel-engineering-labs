<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/third-party-sync', \App\Http\Controllers\Labs\ThirdPartySyncBranchDemoController::class)->name('labs.third-party-sync.index');
