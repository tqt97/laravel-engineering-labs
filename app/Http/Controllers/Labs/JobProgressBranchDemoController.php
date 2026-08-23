<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class JobProgressBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('job-progress.index', ['title' => 'Job Progress', 'branch' => 'feat/job-progress/invariant-safe', 'phase' => 'invariant-safe', 'feature' => config('lab-job-progress')]);
    }
}
