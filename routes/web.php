<?php

use App\Http\Controllers\Labs\FederatedSearchDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/federated-search');
Route::get('/labs/federated-search', FederatedSearchDemoController::class)->name('labs.federated-search.index');
