<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ApiVersioningDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('api-versioning');

        return view('api-versioning.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/api-versioning.css',
            'featureJs' => 'resources/js/features/api-versioning.js',
            'branch' => 'feat/api-versioning/deprecation-policy',
        ]);
    }
}
