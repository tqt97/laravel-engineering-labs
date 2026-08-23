<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class AuditLogBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('audit-log.index', ['title' => 'Audit Log', 'branch' => 'feat/audit-log/domain-observer', 'phase' => 'domain-observer', 'feature' => config('audit-log')]);
    }
}
