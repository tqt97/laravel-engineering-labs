<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/media-upload', \App\Http\Controllers\Labs\MediaUploadBranchDemoController::class)->name('labs.media-upload.index');
