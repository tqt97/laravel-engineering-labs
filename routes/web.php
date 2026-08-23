<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\LargeExportDemoController;
Route::get('/labs/large-export', LargeExportDemoController::class)->name('labs.large-export.index');
