<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class AbandonedCartReminderLab extends AbstractRoadmapLab
{
    protected string $key = 'abandoned-cart-reminder';
    protected string $title = "Abandoned cart reminder";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "gửi đúng một lần theo window";
    protected string $problem = "gửi đúng một lần theo window";
    protected string $invariant = "Invariant: scheduler, idempotency, notification";
    protected string $failure = "Baseline không xử lý đầy đủ: gửi đúng một lần theo window";
    protected string $safeMechanism = "Áp dụng scheduler, idempotency, notification để bảo vệ invariant và làm failure có evidence quan sát được.";
}
