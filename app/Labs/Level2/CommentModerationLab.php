<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class CommentModerationLab extends AbstractRoadmapLab
{
    protected string $key = 'comment-moderation';
    protected string $title = "Comment moderation";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "pending/approved/rejected";
    protected string $problem = "pending/approved/rejected";
    protected string $invariant = "Invariant: State, Policy, audit";
    protected string $failure = "Baseline không xử lý đầy đủ: pending/approved/rejected";
    protected string $safeMechanism = "Áp dụng State, Policy, audit để bảo vệ invariant và làm failure có evidence quan sát được.";
}
