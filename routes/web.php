<?php

use App\Http\Controllers\Labs\SoftDeleteLifecycleDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/soft-delete-lifecycle');
Route::get('/labs/soft-delete-lifecycle', SoftDeleteLifecycleDemoController::class)->name('labs.soft-delete-lifecycle.index');
