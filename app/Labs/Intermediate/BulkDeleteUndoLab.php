<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class BulkDeleteUndoLab extends AbstractIntermediateLab
{
    protected string $key = 'bulk-delete-undo';
    protected string $title = 'Bulk delete có undo window';
    protected string $category = 'Data Lifecycle';
    protected string $summary = 'User xóa nhầm hàng trăm record cần cơ hội hoàn tác có giới hạn.';
    protected string $problem = 'User xóa nhầm hàng trăm record cần cơ hội hoàn tác có giới hạn.';
    protected string $invariant = 'Undo chỉ phục hồi batch còn trong window và không phá record đã bị thay đổi sau delete.';

    public function controls(): array
    {
        return [
            ['name' => 'count', 'label' => 'Count', 'type' => 'number', 'value' => '120'],
            ['name' => 'undo_after_minutes', 'label' => 'Undo After Minutes', 'type' => 'number', 'value' => '8'],
            ['name' => 'undo_window', 'label' => 'Undo Window', 'type' => 'number', 'value' => '10']
        ];
    }

    public function run(array $input): array
    {

                $evidence = [LabEvidence::row('baseline', 'warning', 'Baseline cố tình đơn giản để thấy pressure trước khi thêm invariant-safe design.', ['input' => $input])];
                return LabEvidence::result('baseline', ['mode' => 'naive'], $evidence);

    }
}
