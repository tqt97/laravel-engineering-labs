<?php

namespace App\Labs\Level4;

use App\Labs\Support\AbstractRoadmapLab;

final class FeatureFlagLifecycleLab extends AbstractRoadmapLab
{
    protected string $key = 'feature-flag-lifecycle';
    protected string $title = "Feature flag lifecycle";
    protected string $category = "Level 4 · Architecture";
    protected string $level = 'Level 4';
    protected string $summary = "flag cũ thành technical debt";
    protected string $problem = "flag cũ thành technical debt";
    protected string $invariant = "Invariant: ownership, expiry, cleanup";
    protected string $failure = "Baseline không xử lý đầy đủ: flag cũ thành technical debt";
    protected string $safeMechanism = "Áp dụng ownership, expiry, cleanup để bảo vệ invariant và làm failure có evidence quan sát được.";
}
