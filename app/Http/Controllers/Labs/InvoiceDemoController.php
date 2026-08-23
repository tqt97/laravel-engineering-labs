<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class InvoiceDemoController extends Controller
{
    public function __invoke(): View
    {
        $feature = config('invoice');

        return view('invoice.index', [
            'title' => $feature['title'],
            'feature' => $feature,
            'featureCss' => 'resources/css/features/invoice.css',
            'featureJs' => 'resources/js/features/invoice.js',
            'branch' => 'feat/invoice/issued-snapshot',
        ]);
    }
}
