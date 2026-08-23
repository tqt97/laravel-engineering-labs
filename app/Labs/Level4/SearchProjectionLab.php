<?php

namespace App\Labs\Level4;

use App\Labs\Support\AbstractRoadmapLab;

final class SearchProjectionLab extends AbstractRoadmapLab
{
    protected string $key = 'search-projection';
    protected string $title = "Search projection";
    protected string $category = "Level 4 · Architecture";
    protected string $level = 'Level 4';
    protected string $summary = "DB commit nhưng index async";
    protected string $problem = "DB commit nhưng index async";
    protected string $invariant = "Invariant: Outbox, projection/rebuild";
    protected string $failure = "Baseline không xử lý đầy đủ: DB commit nhưng index async";
    protected string $safeMechanism = "Áp dụng Outbox, projection/rebuild để bảo vệ invariant và làm failure có evidence quan sát được.";
}
