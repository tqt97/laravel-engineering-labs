<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class BookingBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('booking.index', ['title' => 'Booking', 'branch' => 'feat/booking/optimistic-constraint', 'phase' => 'optimistic-constraint', 'feature' => config('booking')]);
    }
}
