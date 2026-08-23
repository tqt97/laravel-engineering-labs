<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\FileDeduplicationDemoController;
Route::get('/labs/file-deduplication', FileDeduplicationDemoController::class)->name('labs.file-deduplication.index');
