<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/product-search', \App\Http\Controllers\Labs\ProductSearchBranchDemoController::class)->name('labs.product-search.index');
