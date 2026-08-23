<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class OrderNumberBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('order-number.index', ['title' => 'Order Number', 'branch' => 'feat/order-number/atomic-allocation', 'phase' => 'atomic-allocation', 'feature' => config('order-number')]);
    }
}
