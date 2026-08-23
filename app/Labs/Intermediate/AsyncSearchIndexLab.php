<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class AsyncSearchIndexLab extends AbstractIntermediateLab
{
    protected string $key = 'async-search-index';
    protected string $title = 'Search indexing async';
    protected string $category = 'Eventual Consistency';
    protected string $summary = 'DB commit xong nhưng search index chưa cập nhật.';
    protected string $problem = 'DB commit xong nhưng search index chưa cập nhật.';
    protected string $invariant = 'Mọi version đã commit phải cuối cùng được index và event duplicate không làm rollback version.';

    public function controls(): array
    {
        return [
            ['name' => 'db_version', 'label' => 'Db Version', 'type' => 'number', 'value' => '8'],
            ['name' => 'index_version', 'label' => 'Index Version', 'type' => 'number', 'value' => '6'],
            ['name' => 'duplicate_event', 'label' => 'Duplicate Event', 'type' => 'select', 'options' => ['no' => 'Event mới', 'yes' => 'Duplicate']]
        ];
    }

    public function run(array $input): array
    {

                $evidence = [LabEvidence::row('baseline', 'warning', 'Baseline cố tình đơn giản để thấy pressure trước khi thêm invariant-safe design.', ['input' => $input])];
                return LabEvidence::result('baseline', ['mode' => 'naive'], $evidence);

    }
}
