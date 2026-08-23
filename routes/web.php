<?php

use App\Http\Controllers\Labs\CheckoutDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/checkout');
Route::get('/labs/checkout', CheckoutDemoController::class)->name('labs.checkout.index');
