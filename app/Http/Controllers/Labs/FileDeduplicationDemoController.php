<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class FileDeduplicationDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('file-deduplication');

        return view('file-deduplication.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/file-deduplication.css',
            'featureJs' => 'resources/js/features/file-deduplication.js',
            'branch' => 'feat/file-deduplication/reference-counting',
        ]);
    }
}
