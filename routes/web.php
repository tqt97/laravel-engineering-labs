<?php

use App\Http\Controllers\Labs\UniqueSlugDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/unique-slug');
Route::get('/labs/unique-slug', UniqueSlugDemoController::class)->name('labs.unique-slug.index');
