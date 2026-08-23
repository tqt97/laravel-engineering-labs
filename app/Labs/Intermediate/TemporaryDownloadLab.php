<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class TemporaryDownloadLab extends AbstractIntermediateLab
{
    protected string $key = 'temporary-download';
    protected string $title = 'Temporary private download URL';
    protected string $category = 'Security';
    protected string $summary = 'Link private bị chia sẻ hoặc tồn tại quá lâu.';
    protected string $problem = 'Link private bị chia sẻ hoặc tồn tại quá lâu.';
    protected string $invariant = 'Download cần authorization hợp lệ, signature đúng và chưa hết hạn.';

    public function controls(): array
    {
        return [
            ['name' => 'authorized', 'label' => 'Authorized', 'type' => 'select', 'options' => ['yes' => 'Có quyền', 'no' => 'Không quyền']],
            ['name' => 'expires_in', 'label' => 'Expires In', 'type' => 'number', 'value' => '60'],
            ['name' => 'after_seconds', 'label' => 'After Seconds', 'type' => 'number', 'value' => '90']
        ];
    }

    public function run(array $input): array
    {

                $evidence = [LabEvidence::row('baseline', 'warning', 'Baseline cố tình đơn giản để thấy pressure trước khi thêm invariant-safe design.', ['input' => $input])];
                return LabEvidence::result('baseline', ['mode' => 'naive'], $evidence);

    }
}
