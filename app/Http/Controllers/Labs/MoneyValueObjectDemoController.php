<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class MoneyValueObjectDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('money-value-object');

        return view('money-value-object.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/money-value-object.css',
            'featureJs' => 'resources/js/features/money-value-object.js',
            'branch' => 'feat/money-value-object/currency-invariant',
        ]);
    }
}
