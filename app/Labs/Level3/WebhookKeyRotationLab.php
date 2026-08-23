<?php

namespace App\Labs\Level3;

use App\Labs\Support\AbstractRoadmapLab;

final class WebhookKeyRotationLab extends AbstractRoadmapLab
{
    protected string $key = 'webhook-key-rotation';
    protected string $title = "Webhook key rotation";
    protected string $category = "Level 3 · Reliability";
    protected string $level = 'Level 3';
    protected string $summary = "sender đổi signing secret";
    protected string $problem = "sender đổi signing secret";
    protected string $invariant = "Invariant: multiple key verification window";
    protected string $failure = "Baseline không xử lý đầy đủ: sender đổi signing secret";
    protected string $safeMechanism = "Áp dụng multiple key verification window để bảo vệ invariant và làm failure có evidence quan sát được.";
}
