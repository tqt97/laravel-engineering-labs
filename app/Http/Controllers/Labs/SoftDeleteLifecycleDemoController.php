<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class SoftDeleteLifecycleDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('soft-delete-lifecycle');

        return view('soft-delete-lifecycle.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/soft-delete-lifecycle.css',
            'featureJs' => 'resources/js/features/soft-delete-lifecycle.js',
            'branch' => 'feat/soft-delete-lifecycle/retention-purge',
        ]);
    }
}
