<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ZeroDowntimeMigrationDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('zero-downtime-migration');

        return view('zero-downtime-migration.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/zero-downtime-migration.css',
            'featureJs' => 'resources/js/features/zero-downtime-migration.js',
            'branch' => 'feat/zero-downtime-migration/contract-schema',
        ]);
    }
}
