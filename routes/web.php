<?php

use App\Http\Controllers\Labs\PaymentDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/payment');
Route::get('/labs/payment', PaymentDemoController::class)->name('labs.payment.index');
