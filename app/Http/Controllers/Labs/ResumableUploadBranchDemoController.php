<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ResumableUploadBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('resumable-upload.index', ['title' => 'Resumable Upload', 'branch' => 'feat/resumable-upload/invariant-safe', 'phase' => 'invariant-safe', 'feature' => config('lab-resumable-upload')]);
    }
}
