<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class HighScaleBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('high-scale.index', ['title' => 'High Scale', 'branch' => 'feat/high-scale/measurement', 'phase' => 'measurement', 'feature' => config('high-scale')]);
    }
}
