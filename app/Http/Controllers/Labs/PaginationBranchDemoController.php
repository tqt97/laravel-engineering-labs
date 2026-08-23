<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class PaginationBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('pagination.index', ['title' => 'Pagination', 'branch' => 'feat/pagination/stable-order', 'phase' => 'stable-order', 'feature' => config('pagination')]);
    }
}
