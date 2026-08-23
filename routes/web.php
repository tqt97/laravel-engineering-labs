<?php

use App\Http\Controllers\Labs\NotificationDigestDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/notification-digest');
Route::get('/labs/notification-digest', NotificationDigestDemoController::class)->name('labs.notification-digest.index');
