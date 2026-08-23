<?php

namespace App\Labs\Level4;

use App\Labs\Support\AbstractRoadmapLab;

final class CqrsReadModelLab extends AbstractRoadmapLab
{
    protected string $key = 'cqrs-read-model';
    protected string $title = "CQRS read model";
    protected string $category = "Level 4 · Architecture";
    protected string $level = 'Level 4';
    protected string $summary = "read shape khác write model đáng kể";
    protected string $problem = "read shape khác write model đáng kể";
    protected string $invariant = "Invariant: projection, eventual consistency";
    protected string $failure = "Baseline không xử lý đầy đủ: read shape khác write model đáng kể";
    protected string $safeMechanism = "Áp dụng projection, eventual consistency để bảo vệ invariant và làm failure có evidence quan sát được.";
}
