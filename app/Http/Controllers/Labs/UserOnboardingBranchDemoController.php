<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class UserOnboardingBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('user-onboarding.index', ['title' => 'User Onboarding', 'branch' => 'feat/user-onboarding/step-chain', 'phase' => 'step-chain', 'feature' => config('user-onboarding')]);
    }
}
