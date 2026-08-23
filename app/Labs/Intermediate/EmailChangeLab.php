<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class EmailChangeLab extends AbstractIntermediateLab
{
    protected string $key = 'email-change';
    protected string $title = 'Đổi email tài khoản an toàn';
    protected string $category = 'Security';
    protected string $summary = 'Đổi email trực tiếp có thể chiếm tài khoản hoặc va chạm unique email.';
    protected string $problem = 'Đổi email trực tiếp có thể chiếm tài khoản hoặc va chạm unique email.';
    protected string $invariant = 'Email hiện tại chỉ thay sau khi email mới được verify và vẫn unique.';

    public function controls(): array
    {
        return [
            ['name' => 'new_email', 'label' => 'New Email', 'type' => 'text', 'value' => 'new@example.com'],
            ['name' => 'verified', 'label' => 'Verified', 'type' => 'select', 'options' => ['no' => 'Chưa verify', 'yes' => 'Đã verify']]
        ];
    }

    public function run(array $input): array
    {

                $evidence = [LabEvidence::row('baseline', 'warning', 'Baseline cố tình đơn giản để thấy pressure trước khi thêm invariant-safe design.', ['input' => $input])];
                return LabEvidence::result('baseline', ['mode' => 'naive'], $evidence);

    }
}
