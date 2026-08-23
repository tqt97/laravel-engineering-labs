<?php

use App\Http\Controllers\Labs\DataRetentionDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/data-retention');
Route::get('/labs/data-retention', DataRetentionDemoController::class)->name('labs.data-retention.index');
