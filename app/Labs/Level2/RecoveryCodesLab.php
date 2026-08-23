<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class RecoveryCodesLab extends AbstractRoadmapLab
{
    protected string $key = 'recovery-codes';
    protected string $title = "Recovery codes";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "code dùng một lần";
    protected string $problem = "code dùng một lần";
    protected string $invariant = "Invariant: hashing, atomic consume";
    protected string $failure = "Baseline không xử lý đầy đủ: code dùng một lần";
    protected string $safeMechanism = "Áp dụng hashing, atomic consume để bảo vệ invariant và làm failure có evidence quan sát được.";
}
