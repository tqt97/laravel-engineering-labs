<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class CartExpiryBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('cart-expiry.index', ['title' => 'Cart Expiry', 'branch' => 'feat/cart-expiry/baseline', 'phase' => 'baseline', 'feature' => config('lab-cart-expiry')]);
    }
}
