<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ImportPipelineBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('import-pipeline.index', ['title' => 'Import Pipeline', 'branch' => 'feat/import-pipeline/template-method', 'phase' => 'template-method', 'feature' => config('import-pipeline')]);
    }
}
