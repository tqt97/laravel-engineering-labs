<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ThirdPartySyncBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('third-party-sync.index', ['title' => 'Third Party Sync', 'branch' => 'feat/third-party-sync/domain-mapper', 'phase' => 'domain-mapper', 'feature' => config('third-party-sync')]);
    }
}
