<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class NotificationPreferenceBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('notification-preference.index', ['title' => 'Notification Preference', 'branch' => 'feat/notification-preference/invariant-safe', 'phase' => 'invariant-safe', 'feature' => config('lab-notification-preference')]);
    }
}
