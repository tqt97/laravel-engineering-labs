<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ShippingFeeBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('shipping-fee.index', ['title' => 'Shipping Fee', 'branch' => 'feat/shipping-fee/provider-strategy', 'phase' => 'provider-strategy', 'feature' => config('shipping-fee')]);
    }
}
