<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ReportExportBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('report-export.index', ['title' => 'Report Export', 'branch' => 'feat/report-export/format-strategy', 'phase' => 'format-strategy', 'feature' => config('report-export')]);
    }
}
