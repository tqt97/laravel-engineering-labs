<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class NotificationDigestBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('notification-digest.index', ['title' => 'Notification Digest', 'branch' => 'feat/notification-digest/digest-collector', 'phase' => 'digest-collector', 'feature' => config('notification-digest')]);
    }
}
