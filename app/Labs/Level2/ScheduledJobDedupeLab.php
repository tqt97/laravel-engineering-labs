<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class ScheduledJobDedupeLab extends AbstractRoadmapLab
{
    protected string $key = 'scheduled-job-dedupe';
    protected string $title = "Scheduled job dedupe";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "cron nhiều node";
    protected string $problem = "cron nhiều node";
    protected string $invariant = "Invariant: lock, idempotent command";
    protected string $failure = "Baseline không xử lý đầy đủ: cron nhiều node";
    protected string $safeMechanism = "Áp dụng lock, idempotent command để bảo vệ invariant và làm failure có evidence quan sát được.";
}
