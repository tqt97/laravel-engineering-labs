<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class EmailDeduplicationBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('email-deduplication.index', ['title' => 'Email Deduplication', 'branch' => 'feat/email-deduplication/final', 'phase' => 'final', 'feature' => config('lab-email-deduplication')]);
    }
}
