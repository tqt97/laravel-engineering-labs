<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class WebhookOrderingBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('webhook-ordering.index', ['title' => 'Webhook Ordering', 'branch' => 'feat/webhook-ordering/invariant-safe', 'phase' => 'invariant-safe', 'feature' => config('lab-webhook-ordering')]);
    }
}
