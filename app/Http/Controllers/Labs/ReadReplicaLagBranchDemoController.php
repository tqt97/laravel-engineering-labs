<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ReadReplicaLagBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('read-replica-lag.index', ['title' => 'Read Replica Lag', 'branch' => 'feat/read-replica-lag/invariant-safe', 'phase' => 'invariant-safe', 'feature' => config('lab-read-replica-lag')]);
    }
}
