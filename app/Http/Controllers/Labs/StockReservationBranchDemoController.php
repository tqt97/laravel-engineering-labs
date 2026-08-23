<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class StockReservationBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('stock-reservation.index', ['title' => 'Stock Reservation', 'branch' => 'feat/stock-reservation/invariant-safe', 'phase' => 'invariant-safe', 'feature' => config('lab-stock-reservation')]);
    }
}
