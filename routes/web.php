<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\UniqueSlugDemoController;
Route::get('/labs/unique-slug', UniqueSlugDemoController::class)->name('labs.unique-slug.index');
