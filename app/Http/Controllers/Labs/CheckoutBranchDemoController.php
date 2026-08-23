<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class CheckoutBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('checkout.index', ['title' => 'Checkout', 'branch' => 'feat/checkout/application-service', 'phase' => 'application-service', 'feature' => config('checkout')]);
    }
}
