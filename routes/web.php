<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\PromotionDemoController;
Route::get('/labs/promotion', PromotionDemoController::class)->name('labs.promotion.index');
