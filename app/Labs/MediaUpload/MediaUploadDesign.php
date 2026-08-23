<?php

namespace App\Labs\MediaUpload;

final readonly class MediaUploadDecision
{
    public function __construct(
        public bool $allowed,
        public string $reason,
        public array $metadata = [],
    ) {}
}

interface MediaUploadPolicy
{
    public function decide(array $context): MediaUploadDecision;
}

final class SafeMediaUploadPolicy implements MediaUploadPolicy
{
    public function decide(array $context): MediaUploadDecision
    {
        if ($context === []) {
            return new MediaUploadDecision(false, 'empty_context');
        }

        return new MediaUploadDecision(true, 'cloud-adapter', [
            'pattern' => 'Strategy, Pipeline, Adapter',
            'feature' => 'media-upload',
        ]);
    }
}

final class MediaUploadDesign
{
    public function __construct(private MediaUploadPolicy $policy = new SafeMediaUploadPolicy()) {}

    public function execute(array $input): MediaUploadDecision
    {
        return $this->policy->decide($input);
    }

    public function invariant(): string
    {
        return 'File chỉ được publish sau khi validation và processing bắt buộc hoàn tất; metadata phải tương ứng đúng object đã lưu.';
    }
}
