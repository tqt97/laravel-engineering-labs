<?php

namespace App\Labs\Domains\Finance;

use App\Labs\Support\AbstractRoadmapLab;

final class MonthlyClosingLab extends AbstractRoadmapLab
{
    protected string $key = 'monthly-closing';
    protected string $title = "Monthly Accounting Close";
    protected string $category = 'Domain · Finance · Level 4';
    protected string $level = 'Domain Level 4';
    protected string $summary = "Kh\u00f3a k\u1ef3 k\u1ebf to\u00e1n nh\u01b0ng v\u1eabn c\u00f3 correction";
    protected string $problem = "Kh\u00f3a k\u1ef3 k\u1ebf to\u00e1n nh\u01b0ng v\u1eabn c\u00f3 correction";
    protected string $invariant = "Kh\u00f4ng mutate k\u1ef3 \u0111\u00e3 close; correction \u0111i k\u1ef3 m\u1edf b\u1eb1ng adjustment";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: Kh\u00f4ng mutate k\u1ef3 \u0111\u00e3 close; correction \u0111i k\u1ef3 m\u1edf b\u1eb1ng adjustment";
    protected string $safeMechanism = "Baseline c\u1ed1 t\u00ecnh gi\u1eef implementation tr\u1ef1c ti\u1ebfp \u0111\u1ec3 quan s\u00e1t failure pressure.";
}
