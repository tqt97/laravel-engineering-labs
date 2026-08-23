<?php

namespace App\Labs\Level4;

use App\Labs\Support\AbstractRoadmapLab;

final class Uuidv7SnowflakeIdsLab extends AbstractRoadmapLab
{
    protected string $key = 'uuidv7-snowflake-ids';
    protected string $title = "UUIDv7/Snowflake IDs";
    protected string $category = "Level 4 · Architecture";
    protected string $level = 'Level 4';
    protected string $summary = "ID phân tán và locality";
    protected string $problem = "ID phân tán và locality";
    protected string $invariant = "Invariant: ordering, uniqueness, DB index";
    protected string $failure = "Baseline không xử lý đầy đủ: ID phân tán và locality";
    protected string $safeMechanism = "Áp dụng ordering, uniqueness, DB index để bảo vệ invariant và làm failure có evidence quan sát được.";
}
