<?php

use App\Http\Controllers\Labs\MultiTenantDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/multi-tenant');
Route::get('/labs/multi-tenant', MultiTenantDemoController::class)->name('labs.multi-tenant.index');
