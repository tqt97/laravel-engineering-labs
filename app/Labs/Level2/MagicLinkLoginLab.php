<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class MagicLinkLoginLab extends AbstractRoadmapLab
{
    protected string $key = 'magic-link-login';
    protected string $title = "Magic link login";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "passwordless link một lần";
    protected string $problem = "passwordless link một lần";
    protected string $invariant = "Invariant: token, expiry, replay prevention";
    protected string $failure = "Baseline không xử lý đầy đủ: passwordless link một lần";
    protected string $safeMechanism = "Áp dụng token, expiry, replay prevention để bảo vệ invariant và làm failure có evidence quan sát được.";
}
