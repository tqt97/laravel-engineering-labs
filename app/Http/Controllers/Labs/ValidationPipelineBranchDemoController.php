<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class ValidationPipelineBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('validation-pipeline.index', ['title' => 'Validation Pipeline', 'branch' => 'feat/validation-pipeline/validator-baseline', 'phase' => 'validator-baseline', 'feature' => config('validation-pipeline')]);
    }
}
