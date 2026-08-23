<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class SchedulerCoordinationBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('scheduler-coordination.index', ['title' => 'Scheduler Coordination', 'branch' => 'feat/scheduler-coordination/without-overlap', 'phase' => 'without-overlap', 'feature' => config('scheduler-coordination')]);
    }
}
