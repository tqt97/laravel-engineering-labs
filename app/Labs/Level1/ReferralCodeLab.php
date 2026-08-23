<?php

namespace App\Labs\Level1;

use App\Labs\Support\AbstractRoadmapLab;

final class ReferralCodeLab extends AbstractRoadmapLab
{
    protected string $key = 'referral-code';
    protected string $title = "Referral code";
    protected string $category = "Level 1 · Foundation";
    protected string $level = 'Level 1';
    protected string $summary = "unique code + attribution";
    protected string $problem = "unique code + attribution";
    protected string $invariant = "Invariant: unique identity, immutable attribution";
    protected string $failure = "Baseline không xử lý đầy đủ: unique code + attribution";
    protected string $safeMechanism = "Áp dụng unique identity, immutable attribution để bảo vệ invariant và làm failure có evidence quan sát được.";
}
