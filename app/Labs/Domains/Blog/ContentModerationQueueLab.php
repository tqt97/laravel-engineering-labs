<?php

namespace App\Labs\Domains\Blog;

use App\Labs\Support\AbstractRoadmapLab;

final class ContentModerationQueueLab extends AbstractRoadmapLab
{
    protected string $key = 'content-moderation-queue';
    protected string $title = "Content Moderation Queue";
    protected string $category = 'Domain · Blog · Level 3';
    protected string $level = 'Domain Level 3';
    protected string $summary = "B\u00e0i/comment c\u1ea7n duy\u1ec7t v\u1edbi nhi\u1ec1u moderator \u0111\u1ed3ng th\u1eddi";
    protected string $problem = "B\u00e0i/comment c\u1ea7n duy\u1ec7t v\u1edbi nhi\u1ec1u moderator \u0111\u1ed3ng th\u1eddi";
    protected string $invariant = "M\u1ed9t item kh\u00f4ng b\u1ecb hai moderator x\u1eed l\u00fd tr\u00e1i ng\u01b0\u1ee3c";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: M\u1ed9t item kh\u00f4ng b\u1ecb hai moderator x\u1eed l\u00fd tr\u00e1i ng\u01b0\u1ee3c";
    protected string $safeMechanism = "Baseline c\u1ed1 t\u00ecnh gi\u1eef implementation tr\u1ef1c ti\u1ebfp \u0111\u1ec3 quan s\u00e1t failure pressure.";
}
