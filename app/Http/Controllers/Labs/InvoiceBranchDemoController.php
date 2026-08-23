<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class InvoiceBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('invoice.index', ['title' => 'Invoice', 'branch' => 'feat/invoice/calculation-strategy', 'phase' => 'calculation-strategy', 'feature' => config('invoice')]);
    }
}
