<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ThirdPartySyncBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('third-party-sync.index', ['title' => 'Third Party Sync', 'branch' => 'feat/third-party-sync/vendor-adapter', 'phase' => 'vendor-adapter', 'feature' => config('third-party-sync')]);
    }
}
