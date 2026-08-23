<?php

namespace App\Labs\Domains\Logistics;

use App\Labs\Support\AbstractRoadmapLab;

final class RouteStopSequencingLab extends AbstractRoadmapLab
{
    protected string $key = 'route-stop-sequencing';
    protected string $title = "Route Stop Sequencing";
    protected string $category = 'Domain · Logistics · Level 3';
    protected string $level = 'Domain Level 3';
    protected string $summary = "\u0110i\u1ec1u ph\u1ed1i nhi\u1ec1u \u0111i\u1ec3m giao theo route version";
    protected string $problem = "\u0110i\u1ec1u ph\u1ed1i nhi\u1ec1u \u0111i\u1ec3m giao theo route version";
    protected string $invariant = "Driver ch\u1ec9 nh\u1eadn m\u1ed9t active route version v\u00e0 stop order \u1ed5n \u0111\u1ecbnh";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: Driver ch\u1ec9 nh\u1eadn m\u1ed9t active route version v\u00e0 stop order \u1ed5n \u0111\u1ecbnh";
    protected string $safeMechanism = "versioned route plan + acknowledgement";
}
