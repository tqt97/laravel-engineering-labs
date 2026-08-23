<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class ApiKeyRotationLab extends AbstractRoadmapLab
{
    protected string $key = 'api-key-rotation';
    protected string $title = "API key rotation";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "old/new key overlap";
    protected string $problem = "old/new key overlap";
    protected string $invariant = "Invariant: key lifecycle, grace window";
    protected string $failure = "Baseline không xử lý đầy đủ: old/new key overlap";
    protected string $safeMechanism = "Áp dụng key lifecycle, grace window để bảo vệ invariant và làm failure có evidence quan sát được.";
}
