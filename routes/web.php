<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/modular-monolith', \App\Http\Controllers\Labs\ModularMonolithBranchDemoController::class)->name('labs.modular-monolith.index');
