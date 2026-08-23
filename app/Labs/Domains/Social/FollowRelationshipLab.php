<?php

namespace App\Labs\Domains\Social;

use App\Labs\Support\AbstractRoadmapLab;

final class FollowRelationshipLab extends AbstractRoadmapLab
{
    protected string $key = 'follow-relationship';
    protected string $title = "Follow Relationship";
    protected string $category = 'Domain · Social · Level 1';
    protected string $level = 'Domain Level 1';
    protected string $summary = "Follow/unfollow kh\u00f4ng t\u1ea1o duplicate relation";
    protected string $problem = "Follow/unfollow kh\u00f4ng t\u1ea1o duplicate relation";
    protected string $invariant = "M\u1ed9t follower-target ch\u1ec9 c\u00f3 m\u1ed9t active relationship";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: M\u1ed9t follower-target ch\u1ec9 c\u00f3 m\u1ed9t active relationship";
    protected string $safeMechanism = "Baseline c\u1ed1 t\u00ecnh gi\u1eef implementation tr\u1ef1c ti\u1ebfp \u0111\u1ec3 quan s\u00e1t failure pressure.";
}
