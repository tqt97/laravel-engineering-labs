<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class DataRetentionBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('data-retention.index', ['title' => 'Data Retention', 'branch' => 'feat/data-retention/hard-delete-baseline', 'phase' => 'hard-delete-baseline', 'feature' => config('data-retention')]);
    }
}
