<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class FeatureFlagDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('feature-flag');

        return view('feature-flag.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/feature-flag.css',
            'featureJs' => 'resources/js/features/feature-flag.js',
            'branch' => 'feat/feature-flag/percentage-rollout',
        ]);
    }
}
