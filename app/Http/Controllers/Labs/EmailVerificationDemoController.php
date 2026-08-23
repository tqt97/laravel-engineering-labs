<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class EmailVerificationDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('email-verification');

        return view('email-verification.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/email-verification.css',
            'featureJs' => 'resources/js/features/email-verification.js',
            'branch' => 'feat/email-verification/single-consume',
        ]);
    }
}
