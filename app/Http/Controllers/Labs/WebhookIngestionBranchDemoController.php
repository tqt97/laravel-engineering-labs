<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class WebhookIngestionBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('webhook-ingestion.index', ['title' => 'Webhook Ingestion', 'branch' => 'feat/webhook-ingestion/signature-verification', 'phase' => 'signature-verification', 'feature' => config('webhook-ingestion')]);
    }
}
