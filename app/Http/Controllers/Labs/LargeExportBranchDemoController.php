<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class LargeExportBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('large-export.index', ['title' => 'Large Export', 'branch' => 'feat/large-export/generator-stream', 'phase' => 'generator-stream', 'feature' => config('large-export')]);
    }
}
