<?php

use App\Http\Controllers\Labs\NotificationDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/notification');
Route::get('/labs/notification', NotificationDemoController::class)->name('labs.notification.index');
