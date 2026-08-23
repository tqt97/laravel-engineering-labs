<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class HighScaleDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('high-scale');

        return view('high-scale.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/high-scale.css',
            'featureJs' => 'resources/js/features/high-scale.js',
            'branch' => 'feat/high-scale/architecture-decision',
        ]);
    }
}
