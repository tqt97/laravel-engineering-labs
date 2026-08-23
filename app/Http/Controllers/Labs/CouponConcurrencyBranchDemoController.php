<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class CouponConcurrencyBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('coupon-concurrency.index', ['title' => 'Coupon Concurrency', 'branch' => 'feat/coupon-concurrency/invariant-safe', 'phase' => 'invariant-safe', 'feature' => config('lab-coupon-concurrency')]);
    }
}
