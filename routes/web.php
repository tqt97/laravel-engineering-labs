<?php

use App\Http\Controllers\Labs\OutboundWebhookDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/outbound-webhook');
Route::get('/labs/outbound-webhook', OutboundWebhookDemoController::class)->name('labs.outbound-webhook.index');
