<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ExternalApiBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('external-api.index', ['title' => 'External API', 'branch' => 'feat/external-api/circuit-breaker', 'phase' => 'circuit-breaker', 'feature' => config('external-api')]);
    }
}
