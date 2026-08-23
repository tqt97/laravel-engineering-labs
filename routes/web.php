<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\DistributedOrderDemoController;
Route::get('/labs/distributed-order', DistributedOrderDemoController::class)->name('labs.distributed-order.index');
