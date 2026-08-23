<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class UserCsvImportDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('user-csv-import');

        return view('user-csv-import.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/user-csv-import.css',
            'featureJs' => 'resources/js/features/user-csv-import.js',
            'branch' => 'feat/user-csv-import/row-pipeline',
        ]);
    }
}
