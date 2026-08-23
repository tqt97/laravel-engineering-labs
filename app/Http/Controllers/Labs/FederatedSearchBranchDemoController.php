<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class FederatedSearchBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('federated-search.index', ['title' => 'Federated Search', 'branch' => 'feat/federated-search/composite-search', 'phase' => 'composite-search', 'feature' => config('federated-search')]);
    }
}
