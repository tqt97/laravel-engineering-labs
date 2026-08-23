<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ShippingFeeDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('shipping-fee');

        return view('shipping-fee.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/shipping-fee.css',
            'featureJs' => 'resources/js/features/shipping-fee.js',
            'branch' => 'feat/shipping-fee/selection-policy',
        ]);
    }
}
