<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/audit-log', \App\Http\Controllers\Labs\AuditLogBranchDemoController::class)->name('labs.audit-log.index');
