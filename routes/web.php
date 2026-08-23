<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\SessionDeviceDemoController;
Route::get('/labs/session-device', SessionDeviceDemoController::class)->name('labs.session-device.index');
