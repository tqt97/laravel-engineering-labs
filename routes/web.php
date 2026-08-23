<?php

use App\Http\Controllers\Labs\OrderEventsDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/order-events');
Route::get('/labs/order-events', OrderEventsDemoController::class)->name('labs.order-events.index');
