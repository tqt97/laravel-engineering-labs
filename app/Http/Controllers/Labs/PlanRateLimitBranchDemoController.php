<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class PlanRateLimitBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('plan-rate-limit.index', ['title' => 'Plan Rate Limit', 'branch' => 'feat/plan-rate-limit/fixed-baseline', 'phase' => 'fixed-baseline', 'feature' => config('plan-rate-limit')]);
    }
}
