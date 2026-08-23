<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class PricingDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('pricing');

        return view('pricing.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/pricing.css',
            'featureJs' => 'resources/js/features/pricing.js',
            'branch' => 'feat/pricing/audit-breakdown',
        ]);
    }
}
