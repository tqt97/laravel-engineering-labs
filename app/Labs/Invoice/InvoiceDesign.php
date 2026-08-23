<?php

namespace App\Labs\Invoice;

interface InvoiceRule
{
    public function supports(array $context): bool;
    public function apply(array $context): array;
}

final class DefaultInvoiceRule implements InvoiceRule
{
    public function supports(array $context): bool
    {
        return true;
    }

    public function apply(array $context): array
    {
        $context['handled_by'] = self::class;
        $context['phase'] = 'invoice-builder';
        return $context;
    }
}

final class InvoiceDesign
{
    public function __construct(private InvoiceRule $rule = new DefaultInvoiceRule()) {}

    public function execute(array $input): array
    {
        if (!$this->rule->supports($input)) {
            throw new \DomainException('Context is not supported by the selected rule.');
        }
        return $this->rule->apply($input);
    }

    public function invariant(): string
    {
        return 'Invoice issued phải là immutable snapshot; tổng = subtotal + tax - discount và dùng integer minor units.';
    }
}
