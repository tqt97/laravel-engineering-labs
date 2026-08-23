<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class SensitiveExportBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('sensitive-export.index', ['title' => 'Sensitive Export', 'branch' => 'feat/sensitive-export/invariant-safe', 'phase' => 'invariant-safe', 'feature' => config('lab-sensitive-export')]);
    }
}
