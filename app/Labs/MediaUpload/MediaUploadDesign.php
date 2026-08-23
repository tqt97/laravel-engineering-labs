<?php

namespace App\Labs\MediaUpload;

interface MediaUploadStep
{
    public function name(): string;
    public function process(array $context): array;
}

final class NormalizeMediaUploadStep implements MediaUploadStep
{
    public function name(): string { return 'normalize'; }
    public function process(array $context): array
    {
        $context['normalized'] = true;
        return $context;
    }
}

final class MediaUploadDesign
{
    /** @param list<MediaUploadStep> $steps */
    public function __construct(private array $steps = [new NormalizeMediaUploadStep()]) {}

    public function execute(array $input): array
    {
        foreach ($this->steps as $step) {
            $input = $step->process($input);
        }
        $input['phase'] = 'processing-pipeline';
        return $input;
    }

    public function invariant(): string
    {
        return 'File chỉ được publish sau khi validation và processing bắt buộc hoàn tất; metadata phải tương ứng đúng object đã lưu.';
    }
}
