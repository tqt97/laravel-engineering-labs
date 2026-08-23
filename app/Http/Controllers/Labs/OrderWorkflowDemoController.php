<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class OrderWorkflowDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('order-workflow');

        return view('order-workflow.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/order-workflow.css',
            'featureJs' => 'resources/js/features/order-workflow.js',
            'branch' => 'feat/order-workflow/orchestration',
        ]);
    }
}
