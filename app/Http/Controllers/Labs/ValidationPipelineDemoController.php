<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ValidationPipelineDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('validation-pipeline');

        return view('validation-pipeline.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/validation-pipeline.css',
            'featureJs' => 'resources/js/features/validation-pipeline.js',
            'branch' => 'feat/validation-pipeline/error-aggregation',
        ]);
    }
}
