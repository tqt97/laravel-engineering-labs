<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ReportExportBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('report-export.index', ['title' => 'Report Export', 'branch' => 'feat/report-export/exporter-factory', 'phase' => 'exporter-factory', 'feature' => config('report-export')]);
    }
}
