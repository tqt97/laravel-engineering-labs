<?php

namespace App\Labs\Domains\Saas;

use App\Labs\Support\AbstractRoadmapLab;

final class PlanChangeProrationLab extends AbstractRoadmapLab
{
    protected string $key = 'plan-change-proration';
    protected string $title = "Plan Change Proration";
    protected string $category = 'Domain · Saas · Level 2';
    protected string $level = 'Domain Level 2';
    protected string $summary = "Upgrade/downgrade gi\u1eefa chu k\u1ef3 c\u1ea7n t\u00ednh ti\u1ec1n \u0111\u00fang";
    protected string $problem = "Upgrade/downgrade gi\u1eefa chu k\u1ef3 c\u1ea7n t\u00ednh ti\u1ec1n \u0111\u00fang";
    protected string $invariant = "Proration deterministic theo integer minor units v\u00e0 billing period";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: Proration deterministic theo integer minor units v\u00e0 billing period";
    protected string $safeMechanism = "money value + proration policy";
}
