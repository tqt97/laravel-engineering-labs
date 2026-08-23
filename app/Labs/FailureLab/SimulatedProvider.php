<?php

namespace App\Labs\FailureLab;

final class SimulatedProvider
{
    public function respond(ProviderScenario $scenario, int $attempt): array
    {
        return match ($scenario) {
            ProviderScenario::Success => ['status' => 200, 'retry_after_ms' => 0, 'body' => 'OK'],
            ProviderScenario::RateLimitedThenSuccess => $attempt < 3
                ? ['status' => 429, 'retry_after_ms' => 50, 'body' => 'Rate limited']
                : ['status' => 200, 'retry_after_ms' => 0, 'body' => 'Recovered'],
            ProviderScenario::ServerErrorThenSuccess => $attempt < 3
                ? ['status' => 503, 'retry_after_ms' => 0, 'body' => 'Unavailable']
                : ['status' => 200, 'retry_after_ms' => 0, 'body' => 'Recovered'],
            ProviderScenario::TimeoutThenSuccess => $attempt < 2
                ? ['status' => 0, 'retry_after_ms' => 0, 'body' => 'Timeout']
                : ['status' => 200, 'retry_after_ms' => 0, 'body' => 'Recovered'],
            ProviderScenario::PermanentFailure => ['status' => 422, 'retry_after_ms' => 0, 'body' => 'Invalid payload'],
        };
    }
}
