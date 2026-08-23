<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class OutboundWebhookDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('outbound-webhook');

        return view('outbound-webhook.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/outbound-webhook.css',
            'featureJs' => 'resources/js/features/outbound-webhook.js',
            'branch' => 'feat/outbound-webhook/retry-policy',
        ]);
    }
}
