<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class UnreadCounterBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('unread-counter.index', ['title' => 'Unread Counter', 'branch' => 'feat/unread-counter/baseline', 'phase' => 'baseline', 'feature' => config('lab-unread-counter')]);
    }
}
