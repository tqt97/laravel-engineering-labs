<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\WebhookIngestionDemoController;
Route::get('/labs/webhook-ingestion', WebhookIngestionDemoController::class)->name('labs.webhook-ingestion.index');
