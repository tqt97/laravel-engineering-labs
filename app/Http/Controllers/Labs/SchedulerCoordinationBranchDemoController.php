<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class SchedulerCoordinationBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('scheduler-coordination.index', ['title' => 'Scheduler Coordination', 'branch' => 'feat/scheduler-coordination/single-node-baseline', 'phase' => 'single-node-baseline', 'feature' => config('scheduler-coordination')]);
    }
}
