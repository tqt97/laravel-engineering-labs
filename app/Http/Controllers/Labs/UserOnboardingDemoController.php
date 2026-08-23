<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class UserOnboardingDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('user-onboarding');

        return view('user-onboarding.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/user-onboarding.css',
            'featureJs' => 'resources/js/features/user-onboarding.js',
            'branch' => 'feat/user-onboarding/resume-checkpoint',
        ]);
    }
}
