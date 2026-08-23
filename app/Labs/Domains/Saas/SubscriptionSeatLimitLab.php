<?php

namespace App\Labs\Domains\Saas;

use App\Labs\Support\AbstractRoadmapLab;

final class SubscriptionSeatLimitLab extends AbstractRoadmapLab
{
    protected string $key = 'subscription-seat-limit';
    protected string $title = "Subscription Seat Limit";
    protected string $category = 'Domain · Saas · Level 1';
    protected string $level = 'Domain Level 1';
    protected string $summary = "Workspace gi\u1edbi h\u1ea1n s\u1ed1 th\u00e0nh vi\u00ean theo g\u00f3i";
    protected string $problem = "Workspace gi\u1edbi h\u1ea1n s\u1ed1 th\u00e0nh vi\u00ean theo g\u00f3i";
    protected string $invariant = "Active seats kh\u00f4ng v\u01b0\u1ee3t entitlement";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: Active seats kh\u00f4ng v\u01b0\u1ee3t entitlement";
    protected string $safeMechanism = "entitlement policy + atomic seat allocation";
}
