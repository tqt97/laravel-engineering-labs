<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class SessionDeviceDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('session-device');

        return view('session-device.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/session-device.css',
            'featureJs' => 'resources/js/features/session-device.js',
            'branch' => 'feat/session-device/security-rotation',
        ]);
    }
}
