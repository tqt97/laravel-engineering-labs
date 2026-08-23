<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class CacheInvalidationBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('cache-invalidation.index', ['title' => 'Cache Invalidation', 'branch' => 'feat/cache-invalidation/invariant-safe', 'phase' => 'invariant-safe', 'feature' => config('lab-cache-invalidation')]);
    }
}
