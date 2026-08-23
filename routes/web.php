<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\CacheDemoController;
Route::get('/labs/cache', CacheDemoController::class)->name('labs.cache.index');
