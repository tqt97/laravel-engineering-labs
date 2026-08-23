<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ApprovalDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('approval');

        return view('approval.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/approval.css',
            'featureJs' => 'resources/js/features/approval.js',
            'branch' => 'feat/approval/escalation',
        ]);
    }
}
