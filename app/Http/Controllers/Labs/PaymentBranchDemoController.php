<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class PaymentBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('payment.index', ['title' => 'Payment', 'branch' => 'feat/payment/idempotent-webhook', 'phase' => 'idempotent-webhook', 'feature' => config('payment')]);
    }
}
