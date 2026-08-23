<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/report-export', \App\Http\Controllers\Labs\ReportExportBranchDemoController::class)->name('labs.report-export.index');
