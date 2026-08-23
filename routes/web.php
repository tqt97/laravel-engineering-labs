<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/federated-search', \App\Http\Controllers\Labs\FederatedSearchBranchDemoController::class)->name('labs.federated-search.index');
