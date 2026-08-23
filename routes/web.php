<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\MediaUploadDemoController;
Route::get('/labs/media-upload', MediaUploadDemoController::class)->name('labs.media-upload.index');
