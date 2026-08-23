<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ApiRetryBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('api-retry.index', ['title' => 'API Retry', 'branch' => 'feat/api-retry/direct-client', 'phase' => 'direct-client', 'feature' => config('api-retry')]);
    }
}
