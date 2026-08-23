<?php

use App\Http\Controllers\Labs\HighScaleDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/high-scale');
Route::get('/labs/high-scale', HighScaleDemoController::class)->name('labs.high-scale.index');
