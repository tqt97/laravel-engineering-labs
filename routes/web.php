<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/form-draft', \App\Http\Controllers\Labs\FormDraftBranchDemoController::class)->name('labs.form-draft.index');
