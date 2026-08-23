<?php

namespace App\Labs\Domains\Sportsbook;

use App\Labs\Support\AbstractRoadmapLab;

final class BetSlipValidationLab extends AbstractRoadmapLab
{
    protected string $key = 'bet-slip-validation';
    protected string $title = "Bet Slip Validation";
    protected string $category = 'Domain · Sportsbook · Level 1';
    protected string $level = 'Domain Level 1';
    protected string $summary = "Phi\u1ebfu d\u1ef1 \u0111o\u00e1n nhi\u1ec1u l\u1ef1a ch\u1ecdn ph\u1ea3i validate tr\u01b0\u1edbc khi ch\u1ea5p nh\u1eadn";
    protected string $problem = "Phi\u1ebfu d\u1ef1 \u0111o\u00e1n nhi\u1ec1u l\u1ef1a ch\u1ecdn ph\u1ea3i validate tr\u01b0\u1edbc khi ch\u1ea5p nh\u1eadn";
    protected string $invariant = "Selection ph\u1ea3i \u0111ang m\u1edf v\u00e0 stake h\u1ee3p l\u1ec7 t\u1ea1i th\u1eddi \u0111i\u1ec3m accept";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: Selection ph\u1ea3i \u0111ang m\u1edf v\u00e0 stake h\u1ee3p l\u1ec7 t\u1ea1i th\u1eddi \u0111i\u1ec3m accept";
    protected string $safeMechanism = "Baseline c\u1ed1 t\u00ecnh gi\u1eef implementation tr\u1ef1c ti\u1ebfp \u0111\u1ec3 quan s\u00e1t failure pressure.";
}
