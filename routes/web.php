<?php

use App\Http\Controllers\Labs\ThirdPartySyncDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/third-party-sync');
Route::get('/labs/third-party-sync', ThirdPartySyncDemoController::class)->name('labs.third-party-sync.index');
