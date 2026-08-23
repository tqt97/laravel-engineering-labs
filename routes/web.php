<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/notification-digest', \App\Http\Controllers\Labs\NotificationDigestBranchDemoController::class)->name('labs.notification-digest.index');
