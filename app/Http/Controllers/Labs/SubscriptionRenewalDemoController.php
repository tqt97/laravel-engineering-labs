<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class SubscriptionRenewalDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('subscription-renewal');

        return view('subscription-renewal.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/subscription-renewal.css',
            'featureJs' => 'resources/js/features/subscription-renewal.js',
            'branch' => 'feat/subscription-renewal/dunning-policy',
        ]);
    }
}
