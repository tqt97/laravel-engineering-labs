<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class OutboundWebhookBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('outbound-webhook.index', ['title' => 'Outbound Webhook', 'branch' => 'feat/outbound-webhook/direct-call', 'phase' => 'direct-call', 'feature' => config('outbound-webhook')]);
    }
}
