<?php

namespace App\Labs\Level1;

use App\Labs\Support\AbstractRoadmapLab;

final class MaintenanceBannerLab extends AbstractRoadmapLab
{
    protected string $key = 'maintenance-banner';
    protected string $title = "Maintenance banner";
    protected string $category = "Level 1 · Foundation";
    protected string $level = 'Level 1';
    protected string $summary = "schedule + audience";
    protected string $problem = "schedule + audience";
    protected string $invariant = "Invariant: Feature flag, time window";
    protected string $failure = "Baseline không xử lý đầy đủ: schedule + audience";
    protected string $safeMechanism = "Áp dụng Feature flag, time window để bảo vệ invariant và làm failure có evidence quan sát được.";
}
