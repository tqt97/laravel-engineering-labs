<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class MediaUploadBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('media-upload.index', ['title' => 'Media Upload', 'branch' => 'feat/media-upload/processing-pipeline', 'phase' => 'processing-pipeline', 'feature' => config('media-upload')]);
    }
}
