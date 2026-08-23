<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class BookingBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('booking.index', ['title' => 'Booking', 'branch' => 'feat/booking/transaction', 'phase' => 'transaction', 'feature' => config('booking')]);
    }
}
