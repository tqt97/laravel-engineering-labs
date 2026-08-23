<?php

namespace App\Labs\Level1;

use App\Labs\Support\AbstractRoadmapLab;

final class SoIaChiLab extends AbstractRoadmapLab
{
    protected string $key = 'so-ia-chi';
    protected string $title = "Sổ địa chỉ";
    protected string $category = "Level 1 · Foundation";
    protected string $level = 'Level 1';
    protected string $summary = "default address chỉ có một";
    protected string $problem = "default address chỉ có một";
    protected string $invariant = "Invariant: aggregate rule, unique/default invariant";
    protected string $failure = "Baseline không xử lý đầy đủ: default address chỉ có một";
    protected string $safeMechanism = "Áp dụng aggregate rule, unique/default invariant để bảo vệ invariant và làm failure có evidence quan sát được.";
}
