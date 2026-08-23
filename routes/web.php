<?php

use App\Http\Controllers\Labs\ExternalApiDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/external-api');
Route::get('/labs/external-api', ExternalApiDemoController::class)->name('labs.external-api.index');
