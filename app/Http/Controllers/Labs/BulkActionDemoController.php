<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class BulkActionDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('bulk-action');

        return view('bulk-action.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/bulk-action.css',
            'featureJs' => 'resources/js/features/bulk-action.js',
            'branch' => 'feat/bulk-action/partial-result',
        ]);
    }
}
