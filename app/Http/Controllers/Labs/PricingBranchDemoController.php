<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class PricingBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('pricing.index', ['title' => 'Pricing', 'branch' => 'feat/pricing/specification', 'phase' => 'specification', 'feature' => config('pricing')]);
    }
}
