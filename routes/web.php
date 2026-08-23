<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\ProductSearchDemoController;
Route::get('/labs/product-search', ProductSearchDemoController::class)->name('labs.product-search.index');
