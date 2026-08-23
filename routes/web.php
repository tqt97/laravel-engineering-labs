<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\SoftDeleteLifecycleDemoController;
Route::get('/labs/soft-delete-lifecycle', SoftDeleteLifecycleDemoController::class)->name('labs.soft-delete-lifecycle.index');
