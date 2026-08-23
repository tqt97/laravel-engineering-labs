<?php

namespace App\Labs\Level4;

use App\Labs\Support\AbstractRoadmapLab;

final class CanaryConfigRolloutLab extends AbstractRoadmapLab
{
    protected string $key = 'canary-config-rollout';
    protected string $title = "Canary config rollout";
    protected string $category = "Level 4 · Architecture";
    protected string $level = 'Level 4';
    protected string $summary = "config mới chỉ cho % traffic";
    protected string $problem = "config mới chỉ cho % traffic";
    protected string $invariant = "Invariant: feature flag, observability";
    protected string $failure = "Baseline không xử lý đầy đủ: config mới chỉ cho % traffic";
    protected string $safeMechanism = "Áp dụng feature flag, observability để bảo vệ invariant và làm failure có evidence quan sát được.";
}
