<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\NotificationDigestDemoController;
Route::get('/labs/notification-digest', NotificationDigestDemoController::class)->name('labs.notification-digest.index');
