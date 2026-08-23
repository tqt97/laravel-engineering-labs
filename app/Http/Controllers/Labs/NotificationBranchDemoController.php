<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class NotificationBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('notification.index', ['title' => 'Notification', 'branch' => 'feat/notification/delivery-policy', 'phase' => 'delivery-policy', 'feature' => config('notification')]);
    }
}
