<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'project' => 'Laravel Engineering Lab',
    'case_study' => 'notification',
]));

Route::get('/labs/outbound-webhook', \App\Http\Controllers\Labs\OutboundWebhookBranchDemoController::class)->name('labs.outbound-webhook.index');
