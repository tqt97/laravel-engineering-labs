<?php

use App\Http\Controllers\Labs\DocumentAccessDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/document-access');
Route::get('/labs/document-access', DocumentAccessDemoController::class)->name('labs.document-access.index');
