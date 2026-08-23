<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/multi-tenant', \App\Http\Controllers\Labs\MultiTenantBranchDemoController::class)->name('labs.multi-tenant.index');
