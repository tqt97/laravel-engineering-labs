<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ReportExportDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('report-export');

        return view('report-export.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/report-export.css',
            'featureJs' => 'resources/js/features/report-export.js',
            'branch' => 'feat/report-export/template-method',
        ]);
    }
}
