<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ActivityTimelineBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('activity-timeline.index', ['title' => 'Activity Timeline', 'branch' => 'feat/activity-timeline/invariant-safe', 'phase' => 'invariant-safe', 'feature' => config('lab-activity-timeline')]);
    }
}
