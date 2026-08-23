<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class AsyncSearchIndexBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('async-search-index.index', ['title' => 'Async Search Index', 'branch' => 'feat/async-search-index/invariant-safe', 'phase' => 'invariant-safe', 'feature' => config('lab-async-search-index')]);
    }
}
