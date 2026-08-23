<?php

use App\Http\Controllers\Labs\StockAlertDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/stock-alert');
Route::get('/labs/stock-alert', StockAlertDemoController::class)->name('labs.stock-alert.index');
