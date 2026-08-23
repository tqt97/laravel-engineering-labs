<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\MultiTenantDemoController;
Route::get('/labs/multi-tenant', MultiTenantDemoController::class)->name('labs.multi-tenant.index');
