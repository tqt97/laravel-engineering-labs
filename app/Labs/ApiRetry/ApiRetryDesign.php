<?php

namespace App\Labs\ApiRetry;

interface ApiRetryStep
{
    public function name(): string;
    public function process(array $context): array;
}

final class NormalizeApiRetryStep implements ApiRetryStep
{
    public function name(): string { return 'normalize'; }
    public function process(array $context): array
    {
        $context['normalized'] = true;
        return $context;
    }
}

final class ApiRetryDesign
{
    /** @param list<ApiRetryStep> $steps */
    public function __construct(private array $steps = [new NormalizeApiRetryStep()]) {}

    public function execute(array $input): array
    {
        foreach ($this->steps as $step) {
            $input = $step->process($input);
        }
        $input['phase'] = 'retry-backoff';
        return $input;
    }

    public function invariant(): string
    {
        return 'Chỉ retry failure được phân loại là transient; retry phải bounded và không nhân đôi side effect không idempotent.';
    }
}
