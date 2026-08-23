<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class PaginationDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('pagination');

        return view('pagination.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/pagination.css',
            'featureJs' => 'resources/js/features/pagination.js',
            'branch' => 'feat/pagination/index-aware-query',
        ]);
    }
}
