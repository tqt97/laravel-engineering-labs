<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/import-pipeline', \App\Http\Controllers\Labs\ImportPipelineBranchDemoController::class)->name('labs.import-pipeline.index');
