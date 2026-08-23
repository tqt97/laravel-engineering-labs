<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ProductSearchBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('product-search.index', ['title' => 'Product Search', 'branch' => 'feat/product-search/specifications', 'phase' => 'specifications', 'feature' => config('product-search')]);
    }
}
