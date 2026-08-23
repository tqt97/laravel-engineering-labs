<?php

use App\Http\Controllers\Labs\PricingDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/pricing');
Route::get('/labs/pricing', PricingDemoController::class)->name('labs.pricing.index');
