<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class FederatedSearchDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('federated-search');

        return view('federated-search.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/federated-search.css',
            'featureJs' => 'resources/js/features/federated-search.js',
            'branch' => 'feat/federated-search/ranking-strategy',
        ]);
    }
}
