<?php

namespace App\Labs\DocumentAccess;

final readonly class DocumentAccessDecision
{
    public function __construct(
        public bool $allowed,
        public string $reason,
        public array $metadata = [],
    ) {}
}

interface DocumentAccessPolicy
{
    public function decide(array $context): DocumentAccessDecision;
}

final class SafeDocumentAccessPolicy implements DocumentAccessPolicy
{
    public function decide(array $context): DocumentAccessDecision
    {
        if ($context === []) {
            return new DocumentAccessDecision(false, 'empty_context');
        }

        return new DocumentAccessDecision(true, 'decision-chain', [
            'pattern' => 'Policy, Specification, Chain of Responsibility',
            'feature' => 'document-access',
        ]);
    }
}

final class DocumentAccessDesign
{
    public function __construct(private DocumentAccessPolicy $policy = new SafeDocumentAccessPolicy()) {}

    public function execute(array $input): DocumentAccessDecision
    {
        return $this->policy->decide($input);
    }

    public function invariant(): string
    {
        return 'Mọi truy cập tài liệu phải qua cùng authorization boundary; deny rule bắt buộc không được bị rule sau ghi đè.';
    }
}
