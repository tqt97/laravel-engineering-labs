<?php

use App\Http\Controllers\Labs\BookingDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/booking');
Route::get('/labs/booking', BookingDemoController::class)->name('labs.booking.index');
