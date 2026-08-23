<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\FederatedSearchDemoController;
Route::get('/labs/federated-search', FederatedSearchDemoController::class)->name('labs.federated-search.index');
