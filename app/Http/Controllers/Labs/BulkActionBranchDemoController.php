<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class BulkActionBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('bulk-action.index', ['title' => 'Bulk Action', 'branch' => 'feat/bulk-action/loop-baseline', 'phase' => 'loop-baseline', 'feature' => config('bulk-action')]);
    }
}
