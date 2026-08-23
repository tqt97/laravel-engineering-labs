<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class OrderEventsBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('order-events.index', ['title' => 'Order Events', 'branch' => 'feat/order-events/transactional-outbox', 'phase' => 'transactional-outbox', 'feature' => config('order-events')]);
    }
}
