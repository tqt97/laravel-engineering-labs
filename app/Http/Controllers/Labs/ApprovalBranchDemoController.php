<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ApprovalBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('approval.index', ['title' => 'Approval', 'branch' => 'feat/approval/state-machine', 'phase' => 'state-machine', 'feature' => config('approval')]);
    }
}
