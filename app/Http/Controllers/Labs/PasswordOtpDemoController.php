<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class PasswordOtpDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('password-otp');

        return view('password-otp.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/password-otp.css',
            'featureJs' => 'resources/js/features/password-otp.js',
            'branch' => 'feat/password-otp/attempt-rate-limit',
        ]);
    }
}
