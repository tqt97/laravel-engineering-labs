<?php

use App\Http\Controllers\Labs\AuditLogDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/audit-log');
Route::get('/labs/audit-log', AuditLogDemoController::class)->name('labs.audit-log.index');
