<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ThirdPartySyncDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('third-party-sync');

        return view('third-party-sync.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/third-party-sync.css',
            'featureJs' => 'resources/js/features/third-party-sync.js',
            'branch' => 'feat/third-party-sync/anti-corruption-layer',
        ]);
    }
}
