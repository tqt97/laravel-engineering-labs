<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class PasswordOtpBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('password-otp.index', ['title' => 'Password OTP', 'branch' => 'feat/password-otp/otp-state', 'phase' => 'otp-state', 'feature' => config('password-otp')]);
    }
}
