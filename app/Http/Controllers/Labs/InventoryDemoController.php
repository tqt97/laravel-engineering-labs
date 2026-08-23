<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class InventoryDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('inventory');

        return view('inventory.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/inventory.css',
            'featureJs' => 'resources/js/features/inventory.js',
            'branch' => 'feat/inventory/concurrency-control',
        ]);
    }
}
