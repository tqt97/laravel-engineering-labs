<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class JobCancellationBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('job-cancellation.index', ['title' => 'Job Cancellation', 'branch' => 'feat/job-cancellation/invariant-safe', 'phase' => 'invariant-safe', 'feature' => config('lab-job-cancellation')]);
    }
}
