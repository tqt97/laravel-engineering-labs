<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/pagination', \App\Http\Controllers\Labs\PaginationBranchDemoController::class)->name('labs.pagination.index');
