<?php

namespace App\Labs\Domains\Sportsbook;

use App\Labs\Support\AbstractRoadmapLab;

final class OddsSnapshotLab extends AbstractRoadmapLab
{
    protected string $key = 'odds-snapshot';
    protected string $title = "Odds Snapshot";
    protected string $category = 'Domain · Sportsbook · Level 2';
    protected string $level = 'Domain Level 2';
    protected string $summary = "T\u1ef7 l\u1ec7 thay \u0111\u1ed5i gi\u1eefa l\u00fac user xem v\u00e0 x\u00e1c nh\u1eadn phi\u1ebfu";
    protected string $problem = "T\u1ef7 l\u1ec7 thay \u0111\u1ed5i gi\u1eefa l\u00fac user xem v\u00e0 x\u00e1c nh\u1eadn phi\u1ebfu";
    protected string $invariant = "Phi\u1ebfu \u0111\u00e3 accept ph\u1ea3i g\u1eafn \u0111\u00fang odds version \u0111\u00e3 x\u00e1c nh\u1eadn";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: Phi\u1ebfu \u0111\u00e3 accept ph\u1ea3i g\u1eafn \u0111\u00fang odds version \u0111\u00e3 x\u00e1c nh\u1eadn";
    protected string $safeMechanism = "Baseline c\u1ed1 t\u00ecnh gi\u1eef implementation tr\u1ef1c ti\u1ebfp \u0111\u1ec3 quan s\u00e1t failure pressure.";
}
