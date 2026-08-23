<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class BulkDeleteUndoBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('bulk-delete-undo.index', ['title' => 'Bulk Delete Undo', 'branch' => 'feat/bulk-delete-undo/invariant-safe', 'phase' => 'invariant-safe', 'feature' => config('lab-bulk-delete-undo')]);
    }
}
