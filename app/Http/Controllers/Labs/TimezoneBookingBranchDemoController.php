<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class TimezoneBookingBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('timezone-booking.index', ['title' => 'Timezone Booking', 'branch' => 'feat/timezone-booking/invariant-safe', 'phase' => 'invariant-safe', 'feature' => config('lab-timezone-booking')]);
    }
}
