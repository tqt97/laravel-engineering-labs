<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ShoppingCartBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('shopping-cart.index', ['title' => 'Shopping Cart', 'branch' => 'feat/shopping-cart/pricing-strategy', 'phase' => 'pricing-strategy', 'feature' => config('shopping-cart')]);
    }
}
