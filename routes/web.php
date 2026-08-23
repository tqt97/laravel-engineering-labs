<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/document-access', \App\Http\Controllers\Labs\DocumentAccessBranchDemoController::class)->name('labs.document-access.index');
