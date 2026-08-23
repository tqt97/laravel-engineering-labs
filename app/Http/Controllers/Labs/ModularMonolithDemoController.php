<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ModularMonolithDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('modular-monolith');

        return view('modular-monolith.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/modular-monolith.css',
            'featureJs' => 'resources/js/features/modular-monolith.js',
            'branch' => 'feat/modular-monolith/boundary-tests',
        ]);
    }
}
