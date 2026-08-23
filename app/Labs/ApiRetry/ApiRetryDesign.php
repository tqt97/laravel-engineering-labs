<?php

namespace App\Labs\ApiRetry;

interface ApiRetryRule
{
    public function supports(array $context): bool;
    public function apply(array $context): array;
}

final class DefaultApiRetryRule implements ApiRetryRule
{
    public function supports(array $context): bool
    {
        return true;
    }

    public function apply(array $context): array
    {
        $context['handled_by'] = self::class;
        $context['phase'] = 'client-decorator';
        return $context;
    }
}

final class ApiRetryDesign
{
    public function __construct(private ApiRetryRule $rule = new DefaultApiRetryRule()) {}

    public function execute(array $input): array
    {
        if (!$this->rule->supports($input)) {
            throw new \DomainException('Context is not supported by the selected rule.');
        }
        return $this->rule->apply($input);
    }

    public function invariant(): string
    {
        return 'Chỉ retry failure được phân loại là transient; retry phải bounded và không nhân đôi side effect không idempotent.';
    }
}
