<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\MoneyValueObjectDemoController;
Route::get('/labs/money-value-object', MoneyValueObjectDemoController::class)->name('labs.money-value-object.index');
