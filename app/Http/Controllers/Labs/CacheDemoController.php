<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class CacheDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('cache');

        return view('cache.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/cache.css',
            'featureJs' => 'resources/js/features/cache.js',
            'branch' => 'feat/cache/stale-while-revalidate',
        ]);
    }
}
