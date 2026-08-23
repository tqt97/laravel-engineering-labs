<?php

use App\Http\Controllers\Labs\ZeroDowntimeMigrationDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/zero-downtime-migration');
Route::get('/labs/zero-downtime-migration', ZeroDowntimeMigrationDemoController::class)->name('labs.zero-downtime-migration.index');
