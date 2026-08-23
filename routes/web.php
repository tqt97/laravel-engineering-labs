<?php

use App\Http\Controllers\Labs\ImportPipelineDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/import-pipeline');
Route::get('/labs/import-pipeline', ImportPipelineDemoController::class)->name('labs.import-pipeline.index');
