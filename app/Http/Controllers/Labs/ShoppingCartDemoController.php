<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ShoppingCartDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('shopping-cart');

        return view('shopping-cart.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/shopping-cart.css',
            'featureJs' => 'resources/js/features/shopping-cart.js',
            'branch' => 'feat/shopping-cart/pricing-rules',
        ]);
    }
}
