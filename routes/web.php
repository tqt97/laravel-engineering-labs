<?php

use App\Http\Controllers\Labs\ProductSearchDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/product-search');
Route::get('/labs/product-search', ProductSearchDemoController::class)->name('labs.product-search.index');
