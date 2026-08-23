<?php

namespace App\Labs\AuditLog;

final readonly class AuditLogDecision
{
    public function __construct(
        public bool $allowed,
        public string $reason,
        public array $metadata = [],
    ) {}
}

interface AuditLogPolicy
{
    public function decide(array $context): AuditLogDecision;
}

final class SafeAuditLogPolicy implements AuditLogPolicy
{
    public function decide(array $context): AuditLogDecision
    {
        if ($context === []) {
            return new AuditLogDecision(false, 'empty_context');
        }

        return new AuditLogDecision(true, 'correlation-context', [
            'pattern' => 'Observer, Decorator',
            'feature' => 'audit-log',
        ]);
    }
}

final class AuditLogDesign
{
    public function __construct(private AuditLogPolicy $policy = new SafeAuditLogPolicy()) {}

    public function execute(array $input): AuditLogDecision
    {
        return $this->policy->decide($input);
    }

    public function invariant(): string
    {
        return 'Audit event phải bất biến về actor/action/subject/time/context và không được thay đổi business result.';
    }
}
