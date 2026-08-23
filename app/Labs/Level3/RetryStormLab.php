<?php

namespace App\Labs\Level3;

use App\Labs\Support\AbstractRoadmapLab;

final class RetryStormLab extends AbstractRoadmapLab
{
    protected string $key = 'retry-storm';
    protected string $title = "Retry storm";
    protected string $category = "Level 3 · Reliability";
    protected string $level = 'Level 3';
    protected string $summary = "provider down, mọi worker retry";
    protected string $problem = "provider down, mọi worker retry";
    protected string $invariant = "Invariant: jitter, backoff, circuit breaker";
    protected string $failure = "Baseline không xử lý đầy đủ: provider down, mọi worker retry";
    protected string $safeMechanism = "Áp dụng jitter, backoff, circuit breaker để bảo vệ invariant và làm failure có evidence quan sát được.";
}
