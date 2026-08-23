<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\DocumentAccessDemoController;
Route::get('/labs/document-access', DocumentAccessDemoController::class)->name('labs.document-access.index');
