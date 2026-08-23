<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class SubscriptionRenewalBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('subscription-renewal.index', ['title' => 'Subscription Renewal', 'branch' => 'feat/subscription-renewal/idempotent-charge', 'phase' => 'idempotent-charge', 'feature' => config('subscription-renewal')]);
    }
}
