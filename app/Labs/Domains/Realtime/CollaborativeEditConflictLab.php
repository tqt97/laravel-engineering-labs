<?php

namespace App\Labs\Domains\Realtime;

use App\Labs\Support\AbstractRoadmapLab;

final class CollaborativeEditConflictLab extends AbstractRoadmapLab
{
    protected string $key = 'collaborative-edit-conflict';
    protected string $title = "Collaborative Edit Conflict";
    protected string $category = 'Domain · Realtime · Level 3';
    protected string $level = 'Domain Level 3';
    protected string $summary = "Hai user s\u1eeda c\u00f9ng t\u00e0i li\u1ec7u realtime";
    protected string $problem = "Hai user s\u1eeda c\u00f9ng t\u00e0i li\u1ec7u realtime";
    protected string $invariant = "Kh\u00f4ng silently overwrite revision m\u1edbi h\u01a1n";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: Kh\u00f4ng silently overwrite revision m\u1edbi h\u01a1n";
    protected string $safeMechanism = "optimistic version + conflict evidence";
}
