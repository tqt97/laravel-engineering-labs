<?php

namespace App\Labs\Domains\Sportsbook;

use App\Labs\Support\AbstractRoadmapLab;

final class LiveEventFeedOrderingLab extends AbstractRoadmapLab
{
    protected string $key = 'live-event-feed-ordering';
    protected string $title = "Live Event Feed Ordering";
    protected string $category = 'Domain · Sportsbook · Level 4';
    protected string $level = 'Domain Level 4';
    protected string $summary = "Feed s\u1ef1 ki\u1ec7n realtime \u0111\u1ebfn tr\u1ec5 ho\u1eb7c sai th\u1ee9 t\u1ef1";
    protected string $problem = "Feed s\u1ef1 ki\u1ec7n realtime \u0111\u1ebfn tr\u1ec5 ho\u1eb7c sai th\u1ee9 t\u1ef1";
    protected string $invariant = "Projection ch\u1ec9 ti\u1ebfn theo event version v\u00e0 ph\u00e1t hi\u1ec7n gap";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: Projection ch\u1ec9 ti\u1ebfn theo event version v\u00e0 ph\u00e1t hi\u1ec7n gap";
    protected string $safeMechanism = "Baseline c\u1ed1 t\u00ecnh gi\u1eef implementation tr\u1ef1c ti\u1ebfp \u0111\u1ec3 quan s\u00e1t failure pressure.";
}
