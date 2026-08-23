<?php

namespace App\Labs\Level3;

use App\Labs\Support\AbstractRoadmapLab;

final class EventSchemaVersioningLab extends AbstractRoadmapLab
{
    protected string $key = 'event-schema-versioning';
    protected string $title = "Event schema versioning";
    protected string $category = "Level 3 · Reliability";
    protected string $level = 'Level 3';
    protected string $summary = "consumer cũ nhận event mới";
    protected string $problem = "consumer cũ nhận event mới";
    protected string $invariant = "Invariant: envelope/version/upcaster";
    protected string $failure = "Baseline không xử lý đầy đủ: consumer cũ nhận event mới";
    protected string $safeMechanism = "Áp dụng envelope/version/upcaster để bảo vệ invariant và làm failure có evidence quan sát được.";
}
