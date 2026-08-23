<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class PaymentReconciliationBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('payment-reconciliation.index', ['title' => 'Payment Reconciliation', 'branch' => 'feat/payment-reconciliation/baseline', 'phase' => 'baseline', 'feature' => config('lab-payment-reconciliation')]);
    }
}
