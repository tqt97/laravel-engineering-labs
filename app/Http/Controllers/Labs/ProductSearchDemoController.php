<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ProductSearchDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('product-search');

        return view('product-search.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/product-search.css',
            'featureJs' => 'resources/js/features/product-search.js',
            'branch' => 'feat/product-search/pagination-indexing',
        ]);
    }
}
