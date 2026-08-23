<?php

use App\Http\Controllers\Labs\ApiVersioningDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/api-versioning');
Route::get('/labs/api-versioning', ApiVersioningDemoController::class)->name('labs.api-versioning.index');
