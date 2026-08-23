<?php

namespace App\Labs\ApiRetry;

final readonly class ApiRetryDecision
{
    public function __construct(
        public bool $allowed,
        public string $reason,
        public array $metadata = [],
    ) {}
}

interface ApiRetryPolicy
{
    public function decide(array $context): ApiRetryDecision;
}

final class SafeApiRetryPolicy implements ApiRetryPolicy
{
    public function decide(array $context): ApiRetryDecision
    {
        if ($context === []) {
            return new ApiRetryDecision(false, 'empty_context');
        }

        return new ApiRetryDecision(true, 'circuit-breaker', [
            'pattern' => 'Decorator, Retry, Circuit Breaker',
            'feature' => 'api-retry',
        ]);
    }
}

final class ApiRetryDesign
{
    public function __construct(private ApiRetryPolicy $policy = new SafeApiRetryPolicy()) {}

    public function execute(array $input): ApiRetryDecision
    {
        return $this->policy->decide($input);
    }

    public function invariant(): string
    {
        return 'Chỉ retry failure được phân loại là transient; retry phải bounded và không nhân đôi side effect không idempotent.';
    }
}
