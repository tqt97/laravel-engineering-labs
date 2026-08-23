<?php

namespace App\Labs\Level4;

use App\Labs\Support\AbstractRoadmapLab;

final class AntiCorruptionLayerLab extends AbstractRoadmapLab
{
    protected string $key = 'anti-corruption-layer';
    protected string $title = "Anti-corruption layer";
    protected string $category = "Level 4 · Architecture";
    protected string $level = 'Level 4';
    protected string $summary = "legacy/external model khác domain";
    protected string $problem = "legacy/external model khác domain";
    protected string $invariant = "Invariant: Adapter, Mapper, ACL";
    protected string $failure = "Baseline không xử lý đầy đủ: legacy/external model khác domain";
    protected string $safeMechanism = "Áp dụng Adapter, Mapper, ACL để bảo vệ invariant và làm failure có evidence quan sát được.";
}
