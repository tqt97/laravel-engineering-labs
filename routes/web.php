<?php

use App\Http\Controllers\Labs\SchedulerCoordinationDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/scheduler-coordination');
Route::get('/labs/scheduler-coordination', SchedulerCoordinationDemoController::class)->name('labs.scheduler-coordination.index');
