<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class DocumentAccessDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('document-access');

        return view('document-access.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/document-access.css',
            'featureJs' => 'resources/js/features/document-access.js',
            'branch' => 'feat/document-access/decision-chain',
        ]);
    }
}
