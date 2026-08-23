<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/user-csv-import', \App\Http\Controllers\Labs\UserCsvImportBranchDemoController::class)->name('labs.user-csv-import.index');
