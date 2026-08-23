<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class CheckoutDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('checkout');

        return view('checkout.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/checkout.css',
            'featureJs' => 'resources/js/features/checkout.js',
            'branch' => 'feat/checkout/transaction-boundary',
        ]);
    }
}
