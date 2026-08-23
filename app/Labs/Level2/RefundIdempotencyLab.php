<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class RefundIdempotencyLab extends AbstractRoadmapLab
{
    protected string $key = 'refund-idempotency';
    protected string $title = "Refund idempotency";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "retry không refund 2 lần";
    protected string $problem = "retry không refund 2 lần";
    protected string $invariant = "Invariant: idempotency key, reconciliation";
    protected string $failure = "Baseline không xử lý đầy đủ: retry không refund 2 lần";
    protected string $safeMechanism = "Áp dụng idempotency key, reconciliation để bảo vệ invariant và làm failure có evidence quan sát được.";
}
