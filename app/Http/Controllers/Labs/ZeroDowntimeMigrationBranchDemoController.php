<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ZeroDowntimeMigrationBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('zero-downtime-migration.index', ['title' => 'Zero Downtime Migration', 'branch' => 'feat/zero-downtime-migration/blocking-change', 'phase' => 'blocking-change', 'feature' => config('zero-downtime-migration')]);
    }
}
