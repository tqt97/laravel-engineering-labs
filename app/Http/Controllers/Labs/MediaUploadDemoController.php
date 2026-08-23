<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class MediaUploadDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('media-upload');

        return view('media-upload.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/media-upload.css',
            'featureJs' => 'resources/js/features/media-upload.js',
            'branch' => 'feat/media-upload/cloud-adapter',
        ]);
    }
}
