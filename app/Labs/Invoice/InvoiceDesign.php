<?php

namespace App\Labs\Invoice;

interface InvoiceStep
{
    public function name(): string;
    public function process(array $context): array;
}

final class NormalizeInvoiceStep implements InvoiceStep
{
    public function name(): string { return 'normalize'; }
    public function process(array $context): array
    {
        $context['normalized'] = true;
        return $context;
    }
}

final class InvoiceDesign
{
    /** @param list<InvoiceStep> $steps */
    public function __construct(private array $steps = [new NormalizeInvoiceStep()]) {}

    public function execute(array $input): array
    {
        foreach ($this->steps as $step) {
            $input = $step->process($input);
        }
        $input['phase'] = 'calculation-strategy';
        return $input;
    }

    public function invariant(): string
    {
        return 'Invoice issued phải là immutable snapshot; tổng = subtotal + tax - discount và dùng integer minor units.';
    }
}
