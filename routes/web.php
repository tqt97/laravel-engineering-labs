<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/distributed-order', \App\Http\Controllers\Labs\DistributedOrderBranchDemoController::class)->name('labs.distributed-order.index');
