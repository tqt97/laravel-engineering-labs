<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/promotion', \App\Http\Controllers\Labs\PromotionBranchDemoController::class)->name('labs.promotion.index');
