<?php

use App\Http\Controllers\Labs\FileDeduplicationDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/file-deduplication');
Route::get('/labs/file-deduplication', FileDeduplicationDemoController::class)->name('labs.file-deduplication.index');
