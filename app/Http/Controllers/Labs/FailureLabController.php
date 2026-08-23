<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use App\Labs\FailureLab\CircuitBreakerLab;
use App\Labs\FailureLab\ConcurrencyLab;
use App\Labs\FailureLab\IdempotencyLab;
use App\Labs\FailureLab\ProviderScenario;
use App\Labs\FailureLab\RetryLab;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class FailureLabController extends Controller
{
    public function index(): View
    {
        return view('labs.failure.index', [
            'labs' => [
                ['key' => 'concurrency', 'title' => 'Concurrency', 'goal' => 'Tái hiện race window và so sánh với conditional atomic update.'],
                ['key' => 'retry', 'title' => 'Retry & Backoff', 'goal' => 'Quan sát retryable/permanent failure theo từng attempt.'],
                ['key' => 'idempotency', 'title' => 'Idempotency', 'goal' => 'Bắn request trùng và chứng minh side effect chỉ chạy một lần.'],
                ['key' => 'external-api', 'title' => 'External API / Circuit Breaker', 'goal' => 'Làm provider lỗi liên tiếp đến khi circuit OPEN.'],
            ],
        ]);
    }

    public function concurrencyReset(ConcurrencyLab $lab): JsonResponse
    {
        return response()->json($lab->reset(1));
    }

    public function concurrencyRun(Request $request, ConcurrencyLab $lab): JsonResponse
    {
        $mode = $request->string('mode')->value() === 'atomic' ? 'atomic' : 'naive';
        return response()->json($lab->reserve($mode, (int) $request->integer('delay_ms', 120)));
    }

    public function retryRun(Request $request, RetryLab $lab): JsonResponse
    {
        $scenario = ProviderScenario::tryFrom($request->string('scenario')->value()) ?? ProviderScenario::RateLimitedThenSuccess;
        return response()->json($lab->run($scenario));
    }

    public function idempotencyReset(IdempotencyLab $lab): JsonResponse
    {
        $lab->reset();
        return response()->json(['outcome' => 'reset']);
    }

    public function idempotencyRun(Request $request, IdempotencyLab $lab): JsonResponse
    {
        $key = trim($request->string('key')->value()) ?: 'order-1001:payment';
        return response()->json($lab->execute($key));
    }

    public function circuitReset(CircuitBreakerLab $lab): JsonResponse
    {
        $lab->reset();
        return response()->json(['outcome' => 'reset', 'state' => 'closed']);
    }

    public function circuitRun(Request $request, CircuitBreakerLab $lab): JsonResponse
    {
        $scenario = ProviderScenario::tryFrom($request->string('scenario')->value()) ?? ProviderScenario::PermanentFailure;
        return response()->json($lab->call($scenario));
    }
}
