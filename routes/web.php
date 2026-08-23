<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/inventory', \App\Http\Controllers\Labs\InventoryBranchDemoController::class)->name('labs.inventory.index');
