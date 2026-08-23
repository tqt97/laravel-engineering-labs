<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\UserCsvImportDemoController;
Route::get('/labs/user-csv-import', UserCsvImportDemoController::class)->name('labs.user-csv-import.index');
