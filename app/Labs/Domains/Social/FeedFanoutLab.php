<?php

namespace App\Labs\Domains\Social;

use App\Labs\Support\AbstractRoadmapLab;

final class FeedFanoutLab extends AbstractRoadmapLab
{
    protected string $key = 'feed-fanout';
    protected string $title = "Social Feed Fanout";
    protected string $category = 'Domain · Social · Level 3';
    protected string $level = 'Domain Level 3';
    protected string $summary = "Fanout b\u00e0i vi\u1ebft cho nhi\u1ec1u follower";
    protected string $problem = "Fanout b\u00e0i vi\u1ebft cho nhi\u1ec1u follower";
    protected string $invariant = "Delivery at-least-once nh\u01b0ng feed item kh\u00f4ng duplicate";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: Delivery at-least-once nh\u01b0ng feed item kh\u00f4ng duplicate";
    protected string $safeMechanism = "Baseline c\u1ed1 t\u00ecnh gi\u1eef implementation tr\u1ef1c ti\u1ebfp \u0111\u1ec3 quan s\u00e1t failure pressure.";
}
