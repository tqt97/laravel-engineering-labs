<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class PaginationBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('pagination.index', ['title' => 'Pagination', 'branch' => 'feat/pagination/cursor-pagination', 'phase' => 'cursor-pagination', 'feature' => config('pagination')]);
    }
}
