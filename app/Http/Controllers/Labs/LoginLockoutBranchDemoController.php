<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class LoginLockoutBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('login-lockout.index', ['title' => 'Login Lockout', 'branch' => 'feat/login-lockout/invariant-safe', 'phase' => 'invariant-safe', 'feature' => config('lab-login-lockout')]);
    }
}
