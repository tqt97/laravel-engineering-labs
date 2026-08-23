<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\ImportPipelineDemoController;
Route::get('/labs/import-pipeline', ImportPipelineDemoController::class)->name('labs.import-pipeline.index');
