<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class DataRetentionDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('data-retention');

        return view('data-retention.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/data-retention.css',
            'featureJs' => 'resources/js/features/data-retention.js',
            'branch' => 'feat/data-retention/audited-purge',
        ]);
    }
}
