<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class NotificationDigestDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('notification-digest');

        return view('notification-digest.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/notification-digest.css',
            'featureJs' => 'resources/js/features/notification-digest.js',
            'branch' => 'feat/notification-digest/idempotent-batch',
        ]);
    }
}
