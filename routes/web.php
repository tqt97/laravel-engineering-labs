<?php

use App\Http\Controllers\Labs\ApiRetryDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/api-retry');
Route::get('/labs/api-retry', ApiRetryDemoController::class)->name('labs.api-retry.index');
