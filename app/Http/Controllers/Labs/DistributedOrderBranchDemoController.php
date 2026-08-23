<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class DistributedOrderBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('distributed-order.index', ['title' => 'Distributed Order', 'branch' => 'feat/distributed-order/process-manager', 'phase' => 'process-manager', 'feature' => config('distributed-order')]);
    }
}
