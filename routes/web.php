<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/session-device', \App\Http\Controllers\Labs\SessionDeviceBranchDemoController::class)->name('labs.session-device.index');
