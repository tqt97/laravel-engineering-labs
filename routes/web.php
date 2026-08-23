<?php

use App\Http\Controllers\Labs\BulkActionDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/bulk-action');
Route::get('/labs/bulk-action', BulkActionDemoController::class)->name('labs.bulk-action.index');
