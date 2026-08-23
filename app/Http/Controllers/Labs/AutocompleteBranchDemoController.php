<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class AutocompleteBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('autocomplete.index', ['title' => 'Autocomplete', 'branch' => 'feat/autocomplete/invariant-safe', 'phase' => 'invariant-safe', 'feature' => config('lab-autocomplete')]);
    }
}
