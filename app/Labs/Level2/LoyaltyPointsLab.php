<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class LoyaltyPointsLab extends AbstractRoadmapLab
{
    protected string $key = 'loyalty-points';
    protected string $title = "Loyalty points";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "earn/redeem/expire";
    protected string $problem = "earn/redeem/expire";
    protected string $invariant = "Invariant: ledger, expiry policy";
    protected string $failure = "Baseline không xử lý đầy đủ: earn/redeem/expire";
    protected string $safeMechanism = "Áp dụng ledger, expiry policy để bảo vệ invariant và làm failure có evidence quan sát được.";
}
