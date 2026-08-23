<?php

namespace App\Labs\Domains\Realtime;

use App\Labs\Support\AbstractRoadmapLab;

final class PresenceRoomLab extends AbstractRoadmapLab
{
    protected string $key = 'presence-room';
    protected string $title = "Realtime Presence Room";
    protected string $category = 'Domain · Realtime · Level 1';
    protected string $level = 'Domain Level 1';
    protected string $summary = "Hi\u1ec3n th\u1ecb ai \u0111ang online trong ph\u00f2ng realtime";
    protected string $problem = "Hi\u1ec3n th\u1ecb ai \u0111ang online trong ph\u00f2ng realtime";
    protected string $invariant = "Presence c\u00f3 TTL; disconnect m\u1ea5t event v\u1eabn ph\u1ea3i t\u1ef1 h\u1ebft h\u1ea1n";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: Presence c\u00f3 TTL; disconnect m\u1ea5t event v\u1eabn ph\u1ea3i t\u1ef1 h\u1ebft h\u1ea1n";
    protected string $safeMechanism = "Baseline c\u1ed1 t\u00ecnh gi\u1eef implementation tr\u1ef1c ti\u1ebfp \u0111\u1ec3 quan s\u00e1t failure pressure.";
}
