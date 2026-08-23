<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class DocumentAccessBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('document-access.index', ['title' => 'Document Access', 'branch' => 'feat/document-access/access-policy', 'phase' => 'access-policy', 'feature' => config('document-access')]);
    }
}
