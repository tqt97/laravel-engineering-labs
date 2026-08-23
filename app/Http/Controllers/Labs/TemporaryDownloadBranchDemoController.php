<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class TemporaryDownloadBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('temporary-download.index', ['title' => 'Temporary Download', 'branch' => 'feat/temporary-download/invariant-safe', 'phase' => 'invariant-safe', 'feature' => config('lab-temporary-download')]);
    }
}
