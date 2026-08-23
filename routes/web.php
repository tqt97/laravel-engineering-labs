<?php

use App\Http\Controllers\Labs\MediaUploadDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/media-upload');
Route::get('/labs/media-upload', MediaUploadDemoController::class)->name('labs.media-upload.index');
