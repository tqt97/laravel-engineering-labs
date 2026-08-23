<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class FormDraftBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('form-draft.index', ['title' => 'Form Draft', 'branch' => 'feat/form-draft/optimistic-lock', 'phase' => 'optimistic-lock', 'feature' => config('form-draft')]);
    }
}
