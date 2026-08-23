<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class CacheBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('cache.index', ['title' => 'Cache', 'branch' => 'feat/cache/stampede-lock', 'phase' => 'stampede-lock', 'feature' => config('cache')]);
    }
}
