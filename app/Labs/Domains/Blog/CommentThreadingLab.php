<?php

namespace App\Labs\Domains\Blog;

use App\Labs\Support\AbstractRoadmapLab;

final class CommentThreadingLab extends AbstractRoadmapLab
{
    protected string $key = 'comment-threading';
    protected string $title = "Comment Threading";
    protected string $category = 'Domain · Blog · Level 1';
    protected string $level = 'Domain Level 1';
    protected string $summary = "B\u00ecnh lu\u1eadn c\u00f3 reply nhi\u1ec1u c\u1ea5p nh\u01b0ng query v\u1eabn ki\u1ec3m so\u00e1t \u0111\u01b0\u1ee3c";
    protected string $problem = "B\u00ecnh lu\u1eadn c\u00f3 reply nhi\u1ec1u c\u1ea5p nh\u01b0ng query v\u1eabn ki\u1ec3m so\u00e1t \u0111\u01b0\u1ee3c";
    protected string $invariant = "Parent ph\u1ea3i thu\u1ed9c c\u00f9ng b\u00e0i vi\u1ebft; depth c\u00f3 gi\u1edbi h\u1ea1n";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: Parent ph\u1ea3i thu\u1ed9c c\u00f9ng b\u00e0i vi\u1ebft; depth c\u00f3 gi\u1edbi h\u1ea1n";
    protected string $safeMechanism = "Baseline c\u1ed1 t\u00ecnh gi\u1eef implementation tr\u1ef1c ti\u1ebfp \u0111\u1ec3 quan s\u00e1t failure pressure.";
}
