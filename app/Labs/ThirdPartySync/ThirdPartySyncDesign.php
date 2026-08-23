<?php

namespace App\Labs\ThirdPartySync;

interface ThirdPartySyncRule
{
    public function supports(array $context): bool;
    public function apply(array $context): array;
}

final class DefaultThirdPartySyncRule implements ThirdPartySyncRule
{
    public function supports(array $context): bool
    {
        return true;
    }

    public function apply(array $context): array
    {
        $context['handled_by'] = self::class;
        $context['phase'] = 'vendor-adapter';
        return $context;
    }
}

final class ThirdPartySyncDesign
{
    public function __construct(private ThirdPartySyncRule $rule = new DefaultThirdPartySyncRule()) {}

    public function execute(array $input): array
    {
        if (!$this->rule->supports($input)) {
            throw new \DomainException('Context is not supported by the selected rule.');
        }
        return $this->rule->apply($input);
    }

    public function invariant(): string
    {
        return 'Domain model nội bộ không phụ thuộc field name, enum hay lỗi đặc thù của vendor.';
    }
}
