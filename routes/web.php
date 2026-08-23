<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/invoice', \App\Http\Controllers\Labs\InvoiceBranchDemoController::class)->name('labs.invoice.index');
