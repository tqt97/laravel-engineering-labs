<?php

use App\Http\Controllers\Labs\ShippingFeeDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/shipping-fee');
Route::get('/labs/shipping-fee', ShippingFeeDemoController::class)->name('labs.shipping-fee.index');
