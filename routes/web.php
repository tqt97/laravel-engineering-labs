<?php

use App\Http\Controllers\Labs\ModularMonolithDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/modular-monolith');
Route::get('/labs/modular-monolith', ModularMonolithDemoController::class)->name('labs.modular-monolith.index');
