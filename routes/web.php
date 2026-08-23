<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\InvoiceDemoController;
Route::get('/labs/invoice', InvoiceDemoController::class)->name('labs.invoice.index');
