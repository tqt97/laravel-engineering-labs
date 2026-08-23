<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class OrderCancellationWindowLab extends AbstractRoadmapLab
{
    protected string $key = 'order-cancellation-window';
    protected string $title = "Order cancellation window";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "chỉ hủy trong N phút/trạng thái";
    protected string $problem = "chỉ hủy trong N phút/trạng thái";
    protected string $invariant = "Invariant: State, Specification, policy";
    protected string $failure = "Baseline không xử lý đầy đủ: chỉ hủy trong N phút/trạng thái";
    protected string $safeMechanism = "Áp dụng State, Specification, policy để bảo vệ invariant và làm failure có evidence quan sát được.";
}
