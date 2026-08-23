<?php

namespace App\Labs\DocumentAccess;

interface DocumentAccessStep
{
    public function name(): string;
    public function process(array $context): array;
}

final class NormalizeDocumentAccessStep implements DocumentAccessStep
{
    public function name(): string { return 'normalize'; }
    public function process(array $context): array
    {
        $context['normalized'] = true;
        return $context;
    }
}

final class DocumentAccessDesign
{
    /** @param list<DocumentAccessStep> $steps */
    public function __construct(private array $steps = [new NormalizeDocumentAccessStep()]) {}

    public function execute(array $input): array
    {
        foreach ($this->steps as $step) {
            $input = $step->process($input);
        }
        $input['phase'] = 'access-specifications';
        return $input;
    }

    public function invariant(): string
    {
        return 'Mọi truy cập tài liệu phải qua cùng authorization boundary; deny rule bắt buộc không được bị rule sau ghi đè.';
    }
}
