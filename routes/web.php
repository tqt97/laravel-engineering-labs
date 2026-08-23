<?php

use App\Http\Controllers\Labs\ShoppingCartDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/shopping-cart');
Route::get('/labs/shopping-cart', ShoppingCartDemoController::class)->name('labs.shopping-cart.index');
