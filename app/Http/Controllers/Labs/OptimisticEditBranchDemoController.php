<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class OptimisticEditBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('optimistic-edit.index', ['title' => 'Optimistic Edit', 'branch' => 'feat/optimistic-edit/invariant-safe', 'phase' => 'invariant-safe', 'feature' => config('lab-optimistic-edit')]);
    }
}
