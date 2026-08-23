<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class LargeExportDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('large-export');

        return view('large-export.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/large-export.css',
            'featureJs' => 'resources/js/features/large-export.js',
            'branch' => 'feat/large-export/queued-parts',
        ]);
    }
}
