<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class OrderWorkflowBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('order-workflow.index', ['title' => 'Order Workflow', 'branch' => 'feat/order-workflow/baseline', 'phase' => 'baseline', 'feature' => config('order-workflow')]);
    }
}
