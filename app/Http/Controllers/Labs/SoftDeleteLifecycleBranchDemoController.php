<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class SoftDeleteLifecycleBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('soft-delete-lifecycle.index', ['title' => 'Soft Delete Lifecycle', 'branch' => 'feat/soft-delete-lifecycle/delete-baseline', 'phase' => 'delete-baseline', 'feature' => config('soft-delete-lifecycle')]);
    }
}
