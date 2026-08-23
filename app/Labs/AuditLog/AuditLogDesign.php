<?php

namespace App\Labs\AuditLog;

interface AuditLogRule
{
    public function supports(array $context): bool;
    public function apply(array $context): array;
}

final class DefaultAuditLogRule implements AuditLogRule
{
    public function supports(array $context): bool
    {
        return true;
    }

    public function apply(array $context): array
    {
        $context['handled_by'] = self::class;
        $context['phase'] = 'domain-observer';
        return $context;
    }
}

final class AuditLogDesign
{
    public function __construct(private AuditLogRule $rule = new DefaultAuditLogRule()) {}

    public function execute(array $input): array
    {
        if (!$this->rule->supports($input)) {
            throw new \DomainException('Context is not supported by the selected rule.');
        }
        return $this->rule->apply($input);
    }

    public function invariant(): string
    {
        return 'Audit event phải bất biến về actor/action/subject/time/context và không được thay đổi business result.';
    }
}
