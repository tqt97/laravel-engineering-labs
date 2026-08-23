<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ApiDeduplicationBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('api-deduplication.index', ['title' => 'API Deduplication', 'branch' => 'feat/api-deduplication/baseline', 'phase' => 'baseline', 'feature' => config('lab-api-deduplication')]);
    }
}
