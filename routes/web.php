<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

use App\Http\Controllers\Labs\OutboundWebhookDemoController;
Route::get('/labs/outbound-webhook', OutboundWebhookDemoController::class)->name('labs.outbound-webhook.index');
