<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class ScheduledPublishLab extends AbstractRoadmapLab
{
    protected string $key = 'scheduled-publish';
    protected string $title = "Scheduled publish";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "worker chạy lặp không publish lại";
    protected string $problem = "worker chạy lặp không publish lại";
    protected string $invariant = "Invariant: scheduler idempotency";
    protected string $failure = "Baseline không xử lý đầy đủ: worker chạy lặp không publish lại";
    protected string $safeMechanism = "Áp dụng scheduler idempotency để bảo vệ invariant và làm failure có evidence quan sát được.";
}
