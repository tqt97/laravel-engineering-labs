<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/notification', \App\Http\Controllers\Labs\NotificationBranchDemoController::class)->name('labs.notification.index');
