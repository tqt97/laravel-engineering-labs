<?php

use App\Http\Controllers\Labs\CacheDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/cache');
Route::get('/labs/cache', CacheDemoController::class)->name('labs.cache.index');
