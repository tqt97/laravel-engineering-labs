<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ApprovalDelegationBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('approval-delegation.index', ['title' => 'Approval Delegation', 'branch' => 'feat/approval-delegation/baseline', 'phase' => 'baseline', 'feature' => config('lab-approval-delegation')]);
    }
}
