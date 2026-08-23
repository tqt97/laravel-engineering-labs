<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class NotificationPreferenceBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('notification-preference.index', ['title' => 'Notification Preference', 'branch' => 'feat/notification-preference/baseline', 'phase' => 'baseline', 'feature' => config('lab-notification-preference')]);
    }
}
