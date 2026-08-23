<?php

use App\Http\Controllers\Labs\EmailVerificationDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/email-verification');
Route::get('/labs/email-verification', EmailVerificationDemoController::class)->name('labs.email-verification.index');
