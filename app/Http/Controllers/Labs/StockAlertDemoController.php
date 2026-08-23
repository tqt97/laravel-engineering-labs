<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class StockAlertDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('stock-alert');

        return view('stock-alert.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/stock-alert.css',
            'featureJs' => 'resources/js/features/stock-alert.js',
            'branch' => 'feat/stock-alert/recovery-reset',
        ]);
    }
}
