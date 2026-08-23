<?php

use App\Http\Controllers\Labs\OrderNumberDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/order-number');
Route::get('/labs/order-number', OrderNumberDemoController::class)->name('labs.order-number.index');
