<?php

namespace App\Labs\Level3;

use App\Labs\Support\AbstractRoadmapLab;

final class OutboxCleanupLab extends AbstractRoadmapLab
{
    protected string $key = 'outbox-cleanup';
    protected string $title = "Outbox cleanup";
    protected string $category = "Level 3 · Reliability";
    protected string $level = 'Level 3';
    protected string $summary = "outbox tăng vô hạn";
    protected string $problem = "outbox tăng vô hạn";
    protected string $invariant = "Invariant: retention, partition/archival";
    protected string $failure = "Baseline không xử lý đầy đủ: outbox tăng vô hạn";
    protected string $safeMechanism = "Áp dụng retention, partition/archival để bảo vệ invariant và làm failure có evidence quan sát được.";
}
