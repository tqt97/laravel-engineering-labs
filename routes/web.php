<?php

use App\Http\Controllers\Labs\OrderWorkflowDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/order-workflow');
Route::get('/labs/order-workflow', OrderWorkflowDemoController::class)->name('labs.order-workflow.index');
