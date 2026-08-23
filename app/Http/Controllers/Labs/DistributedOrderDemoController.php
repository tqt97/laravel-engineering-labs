<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class DistributedOrderDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('distributed-order');

        return view('distributed-order.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/distributed-order.css',
            'featureJs' => 'resources/js/features/distributed-order.js',
            'branch' => 'feat/distributed-order/idempotent-messages',
        ]);
    }
}
