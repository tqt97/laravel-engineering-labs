<?php

use App\Http\Controllers\Labs\LargeExportDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/large-export');
Route::get('/labs/large-export', LargeExportDemoController::class)->name('labs.large-export.index');
