<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class InventoryTransferLab extends AbstractIntermediateLab
{
    protected string $key = 'inventory-transfer';
    protected string $title = 'Inventory transfer giữa kho';
    protected string $category = 'Inventory';
    protected string $summary = 'Source giảm nhưng destination chưa tăng tạo mất stock logic.';
    protected string $problem = 'Source giảm nhưng destination chưa tăng tạo mất stock logic.';
    protected string $invariant = 'Transfer phải có ledger cân bằng; trạng thái incomplete cần retry/compensation.';

    public function controls(): array
    {
        return [
            ['name' => 'source_stock', 'label' => 'Source Stock', 'type' => 'number', 'value' => '10'],
            ['name' => 'qty', 'label' => 'Qty', 'type' => 'number', 'value' => '4'],
            ['name' => 'destination_fail', 'label' => 'Destination Fail', 'type' => 'select', 'options' => ['no' => 'Destination OK', 'yes' => 'Destination fail']]
        ];
    }

    public function run(array $input): array
    {

                $evidence = [LabEvidence::row('baseline', 'warning', 'Baseline cố tình đơn giản để thấy pressure trước khi thêm invariant-safe design.', ['input' => $input])];
                return LabEvidence::result('baseline', ['mode' => 'naive'], $evidence);

    }
}
