<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class NotificationDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('notification');

        return view('notification.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/notification.css',
            'featureJs' => 'resources/js/features/notification.js',
            'branch' => 'feat/notification/final',
        ]);
    }
}
