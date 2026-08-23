<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ApiRetryDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('api-retry');

        return view('api-retry.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/api-retry.css',
            'featureJs' => 'resources/js/features/api-retry.js',
            'branch' => 'feat/api-retry/circuit-breaker',
        ]);
    }
}
