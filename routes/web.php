<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\ApprovalDemoController;
Route::get('/labs/approval', ApprovalDemoController::class)->name('labs.approval.index');
