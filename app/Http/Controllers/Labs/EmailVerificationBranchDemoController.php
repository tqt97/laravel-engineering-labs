<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class EmailVerificationBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('email-verification.index', ['title' => 'Email Verification', 'branch' => 'feat/email-verification/token-baseline', 'phase' => 'token-baseline', 'feature' => config('email-verification')]);
    }
}
