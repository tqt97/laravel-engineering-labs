<?php

namespace App\Labs\Domains\Realtime;

use App\Labs\Support\AbstractRoadmapLab;

final class TypingIndicatorLab extends AbstractRoadmapLab
{
    protected string $key = 'typing-indicator';
    protected string $title = "Typing Indicator";
    protected string $category = 'Domain · Realtime · Level 1';
    protected string $level = 'Domain Level 1';
    protected string $summary = "Hi\u1ec3n th\u1ecb \u0111ang nh\u1eadp m\u00e0 kh\u00f4ng spam broadcast";
    protected string $problem = "Hi\u1ec3n th\u1ecb \u0111ang nh\u1eadp m\u00e0 kh\u00f4ng spam broadcast";
    protected string $invariant = "Typing state l\u00e0 ephemeral, c\u00f3 debounce v\u00e0 expiry";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: Typing state l\u00e0 ephemeral, c\u00f3 debounce v\u00e0 expiry";
    protected string $safeMechanism = "Baseline c\u1ed1 t\u00ecnh gi\u1eef implementation tr\u1ef1c ti\u1ebfp \u0111\u1ec3 quan s\u00e1t failure pressure.";
}
