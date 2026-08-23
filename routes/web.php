<?php

use App\Http\Controllers\Labs\SessionDeviceDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/session-device');
Route::get('/labs/session-device', SessionDeviceDemoController::class)->name('labs.session-device.index');
