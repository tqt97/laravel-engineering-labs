<?php

use App\Http\Controllers\Labs\SubscriptionRenewalDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/subscription-renewal');
Route::get('/labs/subscription-renewal', SubscriptionRenewalDemoController::class)->name('labs.subscription-renewal.index');
