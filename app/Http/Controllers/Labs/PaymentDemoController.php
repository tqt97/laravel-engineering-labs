<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class PaymentDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('payment');

        return view('payment.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/payment.css',
            'featureJs' => 'resources/js/features/payment.js',
            'branch' => 'feat/payment/reconciliation',
        ]);
    }
}
