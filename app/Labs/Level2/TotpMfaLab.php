<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class TotpMfaLab extends AbstractRoadmapLab
{
    protected string $key = 'totp-mfa';
    protected string $title = "TOTP MFA";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "verify window/recovery";
    protected string $problem = "verify window/recovery";
    protected string $invariant = "Invariant: Strategy, secret protection";
    protected string $failure = "Baseline không xử lý đầy đủ: verify window/recovery";
    protected string $safeMechanism = "Áp dụng Strategy, secret protection để bảo vệ invariant và làm failure có evidence quan sát được.";
}
