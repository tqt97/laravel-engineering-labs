<?php

namespace App\Labs\Level3;

use App\Labs\Support\AbstractRoadmapLab;

final class PoisonQueueMessageLab extends AbstractRoadmapLab
{
    protected string $key = 'poison-queue-message';
    protected string $title = "Poison queue message";
    protected string $category = "Level 3 · Reliability";
    protected string $level = 'Level 3';
    protected string $summary = "job fail vô hạn";
    protected string $problem = "job fail vô hạn";
    protected string $invariant = "Invariant: bounded retry, DLQ/failed_jobs";
    protected string $failure = "Baseline không xử lý đầy đủ: job fail vô hạn";
    protected string $safeMechanism = "Áp dụng bounded retry, DLQ/failed_jobs để bảo vệ invariant và làm failure có evidence quan sát được.";
}
