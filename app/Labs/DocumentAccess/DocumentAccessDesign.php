<?php

namespace App\Labs\DocumentAccess;

interface DocumentAccessRule
{
    public function supports(array $context): bool;
    public function apply(array $context): array;
}

final class DefaultDocumentAccessRule implements DocumentAccessRule
{
    public function supports(array $context): bool
    {
        return true;
    }

    public function apply(array $context): array
    {
        $context['handled_by'] = self::class;
        $context['phase'] = 'access-policy';
        return $context;
    }
}

final class DocumentAccessDesign
{
    public function __construct(private DocumentAccessRule $rule = new DefaultDocumentAccessRule()) {}

    public function execute(array $input): array
    {
        if (!$this->rule->supports($input)) {
            throw new \DomainException('Context is not supported by the selected rule.');
        }
        return $this->rule->apply($input);
    }

    public function invariant(): string
    {
        return 'Mọi truy cập tài liệu phải qua cùng authorization boundary; deny rule bắt buộc không được bị rule sau ghi đè.';
    }
}
