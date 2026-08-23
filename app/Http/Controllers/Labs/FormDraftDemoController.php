<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class FormDraftDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('form-draft');

        return view('form-draft.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/form-draft.css',
            'featureJs' => 'resources/js/features/form-draft.js',
            'branch' => 'feat/form-draft/conflict-policy',
        ]);
    }
}
