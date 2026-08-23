<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ImportPreviewBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('import-preview.index', ['title' => 'Import Preview', 'branch' => 'feat/import-preview/final', 'phase' => 'final', 'feature' => config('lab-import-preview')]);
    }
}
