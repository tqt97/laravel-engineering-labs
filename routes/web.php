<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\FormDraftDemoController;
Route::get('/labs/form-draft', FormDraftDemoController::class)->name('labs.form-draft.index');
