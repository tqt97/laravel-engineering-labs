<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class SchedulerCoordinationDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('scheduler-coordination');

        return view('scheduler-coordination.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/scheduler-coordination.css',
            'featureJs' => 'resources/js/features/scheduler-coordination.js',
            'branch' => 'feat/scheduler-coordination/failure-recovery',
        ]);
    }
}
