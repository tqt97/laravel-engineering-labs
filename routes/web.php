<?php

use App\Http\Controllers\Labs\PromotionDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/promotion');
Route::get('/labs/promotion', PromotionDemoController::class)->name('labs.promotion.index');
