<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class BookingDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('booking');

        return view('booking.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/booking.css',
            'featureJs' => 'resources/js/features/booking.js',
            'branch' => 'feat/booking/contention-observability',
        ]);
    }
}
