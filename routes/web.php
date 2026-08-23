<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/validation-pipeline', \App\Http\Controllers\Labs\ValidationPipelineBranchDemoController::class)->name('labs.validation-pipeline.index');
