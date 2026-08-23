<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\ExternalApiDemoController;
Route::get('/labs/external-api', ExternalApiDemoController::class)->name('labs.external-api.index');
