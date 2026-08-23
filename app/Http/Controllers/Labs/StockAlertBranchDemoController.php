<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class StockAlertBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('stock-alert.index', ['title' => 'Stock Alert', 'branch' => 'feat/stock-alert/inline-baseline', 'phase' => 'inline-baseline', 'feature' => config('stock-alert')]);
    }
}
