<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class OrderNumberDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('order-number');

        return view('order-number.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/order-number.css',
            'featureJs' => 'resources/js/features/order-number.js',
            'branch' => 'feat/order-number/format-strategy',
        ]);
    }
}
