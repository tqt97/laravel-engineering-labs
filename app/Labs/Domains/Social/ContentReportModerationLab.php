<?php

namespace App\Labs\Domains\Social;

use App\Labs\Support\AbstractRoadmapLab;

final class ContentReportModerationLab extends AbstractRoadmapLab
{
    protected string $key = 'content-report-moderation';
    protected string $title = "Content Report Moderation";
    protected string $category = 'Domain · Social · Level 2';
    protected string $level = 'Domain Level 2';
    protected string $summary = "Nhi\u1ec1u report cho c\u00f9ng content c\u1ea7n gom v\u00e0 x\u1eed l\u00fd";
    protected string $problem = "Nhi\u1ec1u report cho c\u00f9ng content c\u1ea7n gom v\u00e0 x\u1eed l\u00fd";
    protected string $invariant = "Report ri\u00eang \u0111\u01b0\u1ee3c gi\u1eef, moderation case c\u00f3 state canonical";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: Report ri\u00eang \u0111\u01b0\u1ee3c gi\u1eef, moderation case c\u00f3 state canonical";
    protected string $safeMechanism = "Baseline c\u1ed1 t\u00ecnh gi\u1eef implementation tr\u1ef1c ti\u1ebfp \u0111\u1ec3 quan s\u00e1t failure pressure.";
}
