<?php

use App\Http\Controllers\Labs\PaginationDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/pagination');
Route::get('/labs/pagination', PaginationDemoController::class)->name('labs.pagination.index');
