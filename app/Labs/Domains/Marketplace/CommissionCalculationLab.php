<?php

namespace App\Labs\Domains\Marketplace;

use App\Labs\Support\AbstractRoadmapLab;

final class CommissionCalculationLab extends AbstractRoadmapLab
{
    protected string $key = 'commission-calculation';
    protected string $title = "Marketplace Commission";
    protected string $category = 'Domain · Marketplace · Level 2';
    protected string $level = 'Domain Level 2';
    protected string $summary = "Ph\u00ed n\u1ec1n t\u1ea3ng kh\u00e1c theo seller/category/campaign";
    protected string $problem = "Ph\u00ed n\u1ec1n t\u1ea3ng kh\u00e1c theo seller/category/campaign";
    protected string $invariant = "Commission snapshot ph\u1ea3i deterministic t\u1ea1i order time";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: Commission snapshot ph\u1ea3i deterministic t\u1ea1i order time";
    protected string $safeMechanism = "Baseline c\u1ed1 t\u00ecnh gi\u1eef implementation tr\u1ef1c ti\u1ebfp \u0111\u1ec3 quan s\u00e1t failure pressure.";
}
