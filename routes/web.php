<?php

use App\Http\Controllers\Labs\DistributedOrderDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/distributed-order');
Route::get('/labs/distributed-order', DistributedOrderDemoController::class)->name('labs.distributed-order.index');
