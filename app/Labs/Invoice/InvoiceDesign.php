<?php

namespace App\Labs\Invoice;

final readonly class InvoiceDecision
{
    public function __construct(
        public bool $allowed,
        public string $reason,
        public array $metadata = [],
    ) {}
}

interface InvoicePolicy
{
    public function decide(array $context): InvoiceDecision;
}

final class SafeInvoicePolicy implements InvoicePolicy
{
    public function decide(array $context): InvoiceDecision
    {
        if ($context === []) {
            return new InvoiceDecision(false, 'empty_context');
        }

        return new InvoiceDecision(true, 'issued-snapshot', [
            'pattern' => 'Builder, Strategy',
            'feature' => 'invoice',
        ]);
    }
}

final class InvoiceDesign
{
    public function __construct(private InvoicePolicy $policy = new SafeInvoicePolicy()) {}

    public function execute(array $input): InvoiceDecision
    {
        return $this->policy->decide($input);
    }

    public function invariant(): string
    {
        return 'Invoice issued phải là immutable snapshot; tổng = subtotal + tax - discount và dùng integer minor units.';
    }
}
