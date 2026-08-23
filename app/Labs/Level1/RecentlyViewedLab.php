<?php

namespace App\Labs\Level1;

use App\Labs\Support\AbstractRoadmapLab;

final class RecentlyViewedLab extends AbstractRoadmapLab
{
    protected string $key = 'recently-viewed';
    protected string $title = "Recently viewed";
    protected string $category = "Level 1 · Foundation";
    protected string $level = 'Level 1';
    protected string $summary = "giới hạn N item/user";
    protected string $problem = "giới hạn N item/user";
    protected string $invariant = "Invariant: ordered set, retention";
    protected string $failure = "Baseline không xử lý đầy đủ: giới hạn N item/user";
    protected string $safeMechanism = "Áp dụng ordered set, retention để bảo vệ invariant và làm failure có evidence quan sát được.";
}
