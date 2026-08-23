<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/unique-slug', \App\Http\Controllers\Labs\UniqueSlugBranchDemoController::class)->name('labs.unique-slug.index');
