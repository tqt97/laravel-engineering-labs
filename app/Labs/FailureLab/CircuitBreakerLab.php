<?php

namespace App\Labs\FailureLab;

use Illuminate\Contracts\Cache\Repository as CacheRepository;

final class CircuitBreakerLab
{
    private const KEY = 'failure-lab:circuit-breaker';

    public function __construct(
        private readonly CacheRepository $cache,
        private readonly SimulatedProvider $provider,
    ) {}

    public function call(ProviderScenario $scenario): array
    {
        $state = $this->state();
        $now = time();

        if (($state['open_until'] ?? 0) > $now) {
            return [
                'outcome' => 'short_circuited',
                'state' => 'open',
                'evidence' => [(new Evidence('circuit-check', 'blocked', 'Circuit OPEN: request không chạm provider.', $state))->toArray()],
            ];
        }

        $response = $this->provider->respond($scenario, 1);
        $status = (int) $response['status'];
        $failed = $status !== 200;
        $countsTowardCircuit = $status === 0 || $status === 429 || $status >= 500;
        $failures = $countsTowardCircuit ? ((int) ($state['failures'] ?? 0) + 1) : ($failed ? (int) ($state['failures'] ?? 0) : 0);
        $threshold = max(1, (int) config('failure-labs.circuit_failure_threshold', 3));
        $openSeconds = max(1, (int) config('failure-labs.circuit_open_seconds', 10));
        $openUntil = $failures >= $threshold ? $now + $openSeconds : 0;
        $newState = ['failures' => $failures, 'open_until' => $openUntil];
        $this->cache->put(self::KEY, $newState, 60);

        return [
            'outcome' => $failed ? ($openUntil ? 'opened' : 'provider_failure') : 'success',
            'state' => $openUntil ? 'open' : 'closed',
            'evidence' => [
                (new Evidence('provider-call', $failed ? 'failure' : 'success', "Provider returned {$response['status']}", ['response' => $response]))->toArray(),
                (new Evidence('circuit-state', $openUntil ? 'open' : 'closed', $openUntil ? "Đủ ngưỡng lỗi, circuit chuyển OPEN {$openSeconds} giây." : 'Circuit vẫn CLOSED.', $newState))->toArray(),
            ],
        ];
    }

    public function reset(): void
    {
        $this->cache->forget(self::KEY);
    }

    private function state(): array
    {
        return (array) $this->cache->get(self::KEY, ['failures' => 0, 'open_until' => 0]);
    }
}
