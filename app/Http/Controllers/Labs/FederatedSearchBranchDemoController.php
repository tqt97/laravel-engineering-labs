<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class FederatedSearchBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('federated-search.index', ['title' => 'Federated Search', 'branch' => 'feat/federated-search/single-source', 'phase' => 'single-source', 'feature' => config('federated-search')]);
    }
}
