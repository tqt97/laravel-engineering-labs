<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class GiftCardBalanceLab extends AbstractRoadmapLab
{
    protected string $key = 'gift-card-balance';
    protected string $title = "Gift card balance";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "concurrent spend";
    protected string $problem = "concurrent spend";
    protected string $invariant = "Invariant: ledger, locking, integer money";
    protected string $failure = "Baseline không xử lý đầy đủ: concurrent spend";
    protected string $safeMechanism = "Áp dụng ledger, locking, integer money để bảo vệ invariant và làm failure có evidence quan sát được.";
}
