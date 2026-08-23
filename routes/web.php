<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\HighScaleDemoController;
Route::get('/labs/high-scale', HighScaleDemoController::class)->name('labs.high-scale.index');
