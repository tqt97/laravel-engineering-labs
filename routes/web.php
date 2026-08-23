<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\ThirdPartySyncDemoController;
Route::get('/labs/third-party-sync', ThirdPartySyncDemoController::class)->name('labs.third-party-sync.index');
