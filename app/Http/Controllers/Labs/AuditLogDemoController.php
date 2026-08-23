<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class AuditLogDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('audit-log');

        return view('audit-log.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/audit-log.css',
            'featureJs' => 'resources/js/features/audit-log.js',
            'branch' => 'feat/audit-log/correlation-context',
        ]);
    }
}
