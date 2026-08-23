<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class TenantConfigRolloutBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('tenant-config-rollout.index', ['title' => 'Tenant Config Rollout', 'branch' => 'feat/tenant-config-rollout/invariant-safe', 'phase' => 'invariant-safe', 'feature' => config('lab-tenant-config-rollout')]);
    }
}
