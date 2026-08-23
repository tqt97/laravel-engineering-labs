<?php

use App\Http\Controllers\Labs\WebhookIngestionDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/webhook-ingestion');
Route::get('/labs/webhook-ingestion', WebhookIngestionDemoController::class)->name('labs.webhook-ingestion.index');
