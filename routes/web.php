<?php

use App\Http\Controllers\Labs\PasswordOtpDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/password-otp');
Route::get('/labs/password-otp', PasswordOtpDemoController::class)->name('labs.password-otp.index');
