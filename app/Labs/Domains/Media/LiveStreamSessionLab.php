<?php

namespace App\Labs\Domains\Media;

use App\Labs\Support\AbstractRoadmapLab;

final class LiveStreamSessionLab extends AbstractRoadmapLab
{
    protected string $key = 'live-stream-session';
    protected string $title = "Live Stream Session";
    protected string $category = 'Domain · Media · Level 3';
    protected string $level = 'Domain Level 3';
    protected string $summary = "Qu\u1ea3n l\u00fd live session start/stop/reconnect";
    protected string $problem = "Qu\u1ea3n l\u00fd live session start/stop/reconnect";
    protected string $invariant = "M\u1ed9t channel ch\u1ec9 c\u00f3 m\u1ed9t active session lease";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: M\u1ed9t channel ch\u1ec9 c\u00f3 m\u1ed9t active session lease";
    protected string $safeMechanism = "Baseline c\u1ed1 t\u00ecnh gi\u1eef implementation tr\u1ef1c ti\u1ebfp \u0111\u1ec3 quan s\u00e1t failure pressure.";
}
