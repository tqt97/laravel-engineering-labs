<?php

namespace App\Labs\Domains\Blog;

use App\Labs\Support\AbstractRoadmapLab;

final class PostRevisionHistoryLab extends AbstractRoadmapLab
{
    protected string $key = 'post-revision-history';
    protected string $title = "Post Revision History";
    protected string $category = 'Domain · Blog · Level 1';
    protected string $level = 'Domain Level 1';
    protected string $summary = "Editor c\u1ea7n xem v\u00e0 kh\u00f4i ph\u1ee5c phi\u00ean b\u1ea3n b\u00e0i vi\u1ebft";
    protected string $problem = "Editor c\u1ea7n xem v\u00e0 kh\u00f4i ph\u1ee5c phi\u00ean b\u1ea3n b\u00e0i vi\u1ebft";
    protected string $invariant = "Revision \u0111\u00e3 publish l\u00e0 immutable v\u00e0 restore t\u1ea1o revision m\u1edbi";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: Revision \u0111\u00e3 publish l\u00e0 immutable v\u00e0 restore t\u1ea1o revision m\u1edbi";
    protected string $safeMechanism = "Baseline c\u1ed1 t\u00ecnh gi\u1eef implementation tr\u1ef1c ti\u1ebfp \u0111\u1ec3 quan s\u00e1t failure pressure.";
}
