<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\BulkActionDemoController;
Route::get('/labs/bulk-action', BulkActionDemoController::class)->name('labs.bulk-action.index');
