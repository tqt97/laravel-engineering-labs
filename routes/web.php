<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\ShoppingCartDemoController;
Route::get('/labs/shopping-cart', ShoppingCartDemoController::class)->name('labs.shopping-cart.index');
