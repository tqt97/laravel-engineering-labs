<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/shopping-cart', \App\Http\Controllers\Labs\ShoppingCartBranchDemoController::class)->name('labs.shopping-cart.index');
