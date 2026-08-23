<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class UniqueSlugDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('unique-slug');

        return view('unique-slug.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/unique-slug.css',
            'featureJs' => 'resources/js/features/unique-slug.js',
            'branch' => 'feat/unique-slug/deterministic-suffix',
        ]);
    }
}
