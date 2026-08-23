<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class PromotionBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('promotion.index', ['title' => 'Promotion', 'branch' => 'feat/promotion/eligibility-spec', 'phase' => 'eligibility-spec', 'feature' => config('promotion')]);
    }
}
