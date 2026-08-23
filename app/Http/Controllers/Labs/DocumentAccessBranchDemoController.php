<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class DocumentAccessBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('document-access.index', ['title' => 'Document Access', 'branch' => 'feat/document-access/role-baseline', 'phase' => 'role-baseline', 'feature' => config('document-access')]);
    }
}
