<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class DataRetentionBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('data-retention.index', ['title' => 'Data Retention', 'branch' => 'feat/data-retention/retention-policy', 'phase' => 'retention-policy', 'feature' => config('data-retention')]);
    }
}
