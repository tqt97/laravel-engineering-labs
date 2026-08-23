<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ImportPipelineBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('import-pipeline.index', ['title' => 'Import Pipeline', 'branch' => 'feat/import-pipeline/processing-pipeline', 'phase' => 'processing-pipeline', 'feature' => config('import-pipeline')]);
    }
}
