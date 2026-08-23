<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class PromotionDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('promotion');

        return view('promotion.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/promotion.css',
            'featureJs' => 'resources/js/features/promotion.js',
            'branch' => 'feat/promotion/promotion-chain',
        ]);
    }
}
