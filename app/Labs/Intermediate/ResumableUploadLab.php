<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class ResumableUploadLab extends AbstractIntermediateLab
{
    protected string $key = 'resumable-upload';
    protected string $title = 'Upload file lớn resumable';
    protected string $category = 'Data Pipeline';
    protected string $summary = 'Network rớt giữa upload làm user phải gửi lại toàn bộ file.';
    protected string $problem = 'Network rớt giữa upload làm user phải gửi lại toàn bộ file.';
    protected string $invariant = 'Chunk chỉ được commit một lần, checksum phải đúng và finalize chỉ khi đủ chunk.';

    public function controls(): array
    {
        return [
            ['name' => 'total_chunks', 'label' => 'Total Chunks', 'type' => 'number', 'value' => '5'],
            ['name' => 'received_chunks', 'label' => 'Received Chunks', 'type' => 'number', 'value' => '3'],
            ['name' => 'checksum', 'label' => 'Checksum', 'type' => 'select', 'options' => ['ok' => 'Checksum đúng', 'bad' => 'Checksum sai']]
        ];
    }

    public function run(array $input): array
    {

                $evidence = [LabEvidence::row('baseline', 'warning', 'Baseline cố tình đơn giản để thấy pressure trước khi thêm invariant-safe design.', ['input' => $input])];
                return LabEvidence::result('baseline', ['mode' => 'naive'], $evidence);

    }
}
