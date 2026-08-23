<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\ApiVersioningDemoController;
Route::get('/labs/api-versioning', ApiVersioningDemoController::class)->name('labs.api-versioning.index');
