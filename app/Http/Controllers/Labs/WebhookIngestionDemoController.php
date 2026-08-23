<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class WebhookIngestionDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('webhook-ingestion');

        return view('webhook-ingestion.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/webhook-ingestion.css',
            'featureJs' => 'resources/js/features/webhook-ingestion.js',
            'branch' => 'feat/webhook-ingestion/async-processing',
        ]);
    }
}
