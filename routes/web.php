<?php

use App\Http\Controllers\Labs\FeatureFlagDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/feature-flag');
Route::get('/labs/feature-flag', FeatureFlagDemoController::class)->name('labs.feature-flag.index');
