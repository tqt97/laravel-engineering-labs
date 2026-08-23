<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/external-api', \App\Http\Controllers\Labs\ExternalApiBranchDemoController::class)->name('labs.external-api.index');
