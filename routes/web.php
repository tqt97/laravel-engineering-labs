<?php

use App\Http\Controllers\Labs\MoneyValueObjectDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/money-value-object');
Route::get('/labs/money-value-object', MoneyValueObjectDemoController::class)->name('labs.money-value-object.index');
