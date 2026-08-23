<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class FeatureFlagBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('feature-flag.index', ['title' => 'Feature Flag', 'branch' => 'feat/feature-flag/evaluation-strategy', 'phase' => 'evaluation-strategy', 'feature' => config('feature-flag')]);
    }
}
