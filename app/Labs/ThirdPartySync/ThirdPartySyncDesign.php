<?php

namespace App\Labs\ThirdPartySync;

final readonly class ThirdPartySyncDecision
{
    public function __construct(
        public bool $allowed,
        public string $reason,
        public array $metadata = [],
    ) {}
}

interface ThirdPartySyncPolicy
{
    public function decide(array $context): ThirdPartySyncDecision;
}

final class SafeThirdPartySyncPolicy implements ThirdPartySyncPolicy
{
    public function decide(array $context): ThirdPartySyncDecision
    {
        if ($context === []) {
            return new ThirdPartySyncDecision(false, 'empty_context');
        }

        return new ThirdPartySyncDecision(true, 'anti-corruption-layer', [
            'pattern' => 'Adapter, Mapper, Anti-Corruption Layer',
            'feature' => 'third-party-sync',
        ]);
    }
}

final class ThirdPartySyncDesign
{
    public function __construct(private ThirdPartySyncPolicy $policy = new SafeThirdPartySyncPolicy()) {}

    public function execute(array $input): ThirdPartySyncDecision
    {
        return $this->policy->decide($input);
    }

    public function invariant(): string
    {
        return 'Domain model nội bộ không phụ thuộc field name, enum hay lỗi đặc thù của vendor.';
    }
}
