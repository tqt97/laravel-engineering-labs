<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class MultiTenantBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('multi-tenant.index', ['title' => 'Multi Tenant', 'branch' => 'feat/multi-tenant/tenant-scope', 'phase' => 'tenant-scope', 'feature' => config('multi-tenant')]);
    }
}
