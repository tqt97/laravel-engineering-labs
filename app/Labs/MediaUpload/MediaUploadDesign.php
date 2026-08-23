<?php

namespace App\Labs\MediaUpload;

interface MediaUploadRule
{
    public function supports(array $context): bool;
    public function apply(array $context): array;
}

final class DefaultMediaUploadRule implements MediaUploadRule
{
    public function supports(array $context): bool
    {
        return true;
    }

    public function apply(array $context): array
    {
        $context['handled_by'] = self::class;
        $context['phase'] = 'storage-strategy';
        return $context;
    }
}

final class MediaUploadDesign
{
    public function __construct(private MediaUploadRule $rule = new DefaultMediaUploadRule()) {}

    public function execute(array $input): array
    {
        if (!$this->rule->supports($input)) {
            throw new \DomainException('Context is not supported by the selected rule.');
        }
        return $this->rule->apply($input);
    }

    public function invariant(): string
    {
        return 'File chỉ được publish sau khi validation và processing bắt buộc hoàn tất; metadata phải tương ứng đúng object đã lưu.';
    }
}
