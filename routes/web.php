<?php

use App\Http\Controllers\Labs\PlanRateLimitDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/plan-rate-limit');
Route::get('/labs/plan-rate-limit', PlanRateLimitDemoController::class)->name('labs.plan-rate-limit.index');
