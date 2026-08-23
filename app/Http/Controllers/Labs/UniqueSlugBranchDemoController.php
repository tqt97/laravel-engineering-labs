<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class UniqueSlugBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('unique-slug.index', ['title' => 'Unique Slug', 'branch' => 'feat/unique-slug/exists-check-baseline', 'phase' => 'exists-check-baseline', 'feature' => config('unique-slug')]);
    }
}
