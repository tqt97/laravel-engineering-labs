<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ApiVersioningBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('api-versioning.index', ['title' => 'API Versioning', 'branch' => 'feat/api-versioning/v1-baseline', 'phase' => 'v1-baseline', 'feature' => config('api-versioning')]);
    }
}
