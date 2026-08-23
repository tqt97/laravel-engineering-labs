<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class EmailChangeBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('email-change.index', ['title' => 'Email Change', 'branch' => 'feat/email-change/final', 'phase' => 'final', 'feature' => config('lab-email-change')]);
    }
}
