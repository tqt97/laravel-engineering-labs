<?php

namespace App\Labs\FailureLab;

final class RetryLab
{
    public function __construct(private readonly SimulatedProvider $provider) {}

    public function run(ProviderScenario $scenario, int $maxAttempts = 4): array
    {
        $evidence = [];

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            $response = $this->provider->respond($scenario, $attempt);
            $status = (int) $response['status'];
            $retryable = $status === 0 || $status === 429 || $status >= 500;

            $evidence[] = (new Evidence(
                step: "attempt-{$attempt}",
                status: $status === 200 ? 'success' : ($retryable ? 'retryable' : 'permanent_failure'),
                message: "Provider returned {$status}: {$response['body']}",
                context: [
                    'attempt' => $attempt,
                    'http_status' => $status,
                    'retryable' => $retryable,
                    'retry_after_ms' => $response['retry_after_ms'],
                ],
            ))->toArray();

            if ($status === 200) {
                return ['outcome' => 'success', 'attempts' => $attempt, 'evidence' => $evidence];
            }

            if (! $retryable) {
                return ['outcome' => 'failed_fast', 'attempts' => $attempt, 'evidence' => $evidence];
            }
        }

        return ['outcome' => 'exhausted', 'attempts' => $maxAttempts, 'evidence' => $evidence];
    }
}
