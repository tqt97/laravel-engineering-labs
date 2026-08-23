<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/money-value-object', \App\Http\Controllers\Labs\MoneyValueObjectBranchDemoController::class)->name('labs.money-value-object.index');
