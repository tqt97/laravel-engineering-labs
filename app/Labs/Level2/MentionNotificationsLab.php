<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class MentionNotificationsLab extends AbstractRoadmapLab
{
    protected string $key = 'mention-notifications';
    protected string $title = "Mention notifications";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "`@user` không gửi trùng";
    protected string $problem = "`@user` không gửi trùng";
    protected string $invariant = "Invariant: parsing, dedupe, events";
    protected string $failure = "Baseline không xử lý đầy đủ: `@user` không gửi trùng";
    protected string $safeMechanism = "Áp dụng parsing, dedupe, events để bảo vệ invariant và làm failure có evidence quan sát được.";
}
