<?php

namespace App\Labs\AuditLog;

interface AuditLogStep
{
    public function name(): string;
    public function process(array $context): array;
}

final class NormalizeAuditLogStep implements AuditLogStep
{
    public function name(): string { return 'normalize'; }
    public function process(array $context): array
    {
        $context['normalized'] = true;
        return $context;
    }
}

final class AuditLogDesign
{
    /** @param list<AuditLogStep> $steps */
    public function __construct(private array $steps = [new NormalizeAuditLogStep()]) {}

    public function execute(array $input): array
    {
        foreach ($this->steps as $step) {
            $input = $step->process($input);
        }
        $input['phase'] = 'service-decorator';
        return $input;
    }

    public function invariant(): string
    {
        return 'Audit event phải bất biến về actor/action/subject/time/context và không được thay đổi business result.';
    }
}
