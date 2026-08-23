<?php

use App\Http\Controllers\Labs\InventoryDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/inventory');
Route::get('/labs/inventory', InventoryDemoController::class)->name('labs.inventory.index');
