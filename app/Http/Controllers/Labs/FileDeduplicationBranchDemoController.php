<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class FileDeduplicationBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('file-deduplication.index', ['title' => 'File Deduplication', 'branch' => 'feat/file-deduplication/upload-baseline', 'phase' => 'upload-baseline', 'feature' => config('file-deduplication')]);
    }
}
