<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class SubscriptionRenewalBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('subscription-renewal.index', ['title' => 'Subscription Renewal', 'branch' => 'feat/subscription-renewal/renewal-state', 'phase' => 'renewal-state', 'feature' => config('subscription-renewal')]);
    }
}
