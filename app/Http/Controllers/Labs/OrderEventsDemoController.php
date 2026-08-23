<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class OrderEventsDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('order-events');

        return view('order-events.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/order-events.css',
            'featureJs' => 'resources/js/features/order-events.js',
            'branch' => 'feat/order-events/idempotent-consumer',
        ]);
    }
}
