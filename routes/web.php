<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\InventoryDemoController;
Route::get('/labs/inventory', InventoryDemoController::class)->name('labs.inventory.index');
