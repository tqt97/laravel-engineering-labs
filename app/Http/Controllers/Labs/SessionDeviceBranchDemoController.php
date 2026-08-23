<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class SessionDeviceBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('session-device.index', ['title' => 'Session Device', 'branch' => 'feat/session-device/session-baseline', 'phase' => 'session-baseline', 'feature' => config('session-device')]);
    }
}
