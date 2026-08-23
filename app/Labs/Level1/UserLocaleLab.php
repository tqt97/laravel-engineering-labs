<?php

namespace App\Labs\Level1;

use App\Labs\Support\AbstractRoadmapLab;

final class UserLocaleLab extends AbstractRoadmapLab
{
    protected string $key = 'user-locale';
    protected string $title = "User locale";
    protected string $category = "Level 1 · Foundation";
    protected string $level = 'Level 1';
    protected string $summary = "fallback locale";
    protected string $problem = "fallback locale";
    protected string $invariant = "Invariant: Strategy/config fallback";
    protected string $failure = "Baseline không xử lý đầy đủ: fallback locale";
    protected string $safeMechanism = "Áp dụng Strategy/config fallback để bảo vệ invariant và làm failure có evidence quan sát được.";
}
