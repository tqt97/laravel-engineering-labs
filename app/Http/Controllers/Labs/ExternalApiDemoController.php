<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ExternalApiDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('external-api');

        return view('external-api.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/external-api.css',
            'featureJs' => 'resources/js/features/external-api.js',
            'branch' => 'feat/external-api/rate-limit-observability',
        ]);
    }
}
