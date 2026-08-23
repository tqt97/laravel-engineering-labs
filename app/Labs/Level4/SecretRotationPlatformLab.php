<?php

namespace App\Labs\Level4;

use App\Labs\Support\AbstractRoadmapLab;

final class SecretRotationPlatformLab extends AbstractRoadmapLab
{
    protected string $key = 'secret-rotation-platform';
    protected string $title = "Secret rotation platform";
    protected string $category = "Level 4 · Architecture";
    protected string $level = 'Level 4';
    protected string $summary = "nhiều service cần đổi secret";
    protected string $problem = "nhiều service cần đổi secret";
    protected string $invariant = "Invariant: versioning, distribution";
    protected string $failure = "Baseline không xử lý đầy đủ: nhiều service cần đổi secret";
    protected string $safeMechanism = "Áp dụng versioning, distribution để bảo vệ invariant và làm failure có evidence quan sát được.";
}
