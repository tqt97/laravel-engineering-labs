<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ImportPipelineDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('import-pipeline');

        return view('import-pipeline.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/import-pipeline.css',
            'featureJs' => 'resources/js/features/import-pipeline.js',
            'branch' => 'feat/import-pipeline/batch-checkpoint',
        ]);
    }
}
