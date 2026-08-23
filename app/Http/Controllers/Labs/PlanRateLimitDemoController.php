<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class PlanRateLimitDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('plan-rate-limit');

        return view('plan-rate-limit.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/plan-rate-limit.css',
            'featureJs' => 'resources/js/features/plan-rate-limit.js',
            'branch' => 'feat/plan-rate-limit/distributed-limit',
        ]);
    }
}
