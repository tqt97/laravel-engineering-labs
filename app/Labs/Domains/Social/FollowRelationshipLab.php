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
    protected string $safeMechanism = "composite unique + idempotent command";
}
