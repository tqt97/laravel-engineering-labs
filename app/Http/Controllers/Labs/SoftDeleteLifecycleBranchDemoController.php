<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class SoftDeleteLifecycleBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('soft-delete-lifecycle.index', ['title' => 'Soft Delete Lifecycle', 'branch' => 'feat/soft-delete-lifecycle/restore-conflict', 'phase' => 'restore-conflict', 'feature' => config('soft-delete-lifecycle')]);
    }
}
