<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class MultiTenantDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('multi-tenant');

        return view('multi-tenant.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/multi-tenant.css',
            'featureJs' => 'resources/js/features/multi-tenant.js',
            'branch' => 'feat/multi-tenant/boundary-test',
        ]);
    }
}
