<?php

use App\Http\Controllers\Labs\ValidationPipelineDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/validation-pipeline');
Route::get('/labs/validation-pipeline', ValidationPipelineDemoController::class)->name('labs.validation-pipeline.index');
