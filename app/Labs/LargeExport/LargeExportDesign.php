<?php

namespace App\Labs\LargeExport;

final readonly class LargeExportDecision
{
    public function __construct(
        public bool $allowed,
        public string $reason,
        public array $metadata = [],
    ) {}
}

interface LargeExportPolicy
{
    public function decide(array $context): LargeExportDecision;
}

final class SafeLargeExportPolicy implements LargeExportPolicy
{
    public function decide(array $context): LargeExportDecision
    {
        if ($context === []) {
            return new LargeExportDecision(false, 'empty_context');
        }

        return new LargeExportDecision(true, 'queued-parts', [
            'pattern' => 'Iterator/Generator, Chunking, Queue',
            'feature' => 'large-export',
        ]);
    }
}

final class LargeExportDesign
{
    public function __construct(private LargeExportPolicy $policy = new SafeLargeExportPolicy()) {}

    public function execute(array $input): LargeExportDecision
    {
        return $this->policy->decide($input);
    }

    public function invariant(): string
    {
        return 'Mỗi record phải được export đúng một lần trong snapshot logic đã chọn; memory không tăng tuyến tính theo số record.';
    }
}
