<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ModularMonolithBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('modular-monolith.index', ['title' => 'Modular Monolith', 'branch' => 'feat/modular-monolith/business-modules', 'phase' => 'business-modules', 'feature' => config('modular-monolith')]);
    }
}
