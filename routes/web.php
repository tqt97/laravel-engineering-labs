<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/webhook-ingestion', \App\Http\Controllers\Labs\WebhookIngestionBranchDemoController::class)->name('labs.webhook-ingestion.index');
