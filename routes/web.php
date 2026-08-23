<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\ValidationPipelineDemoController;
Route::get('/labs/validation-pipeline', ValidationPipelineDemoController::class)->name('labs.validation-pipeline.index');
