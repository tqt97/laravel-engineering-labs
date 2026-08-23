<?php

namespace App\Labs\Level1;

use App\Labs\Support\AbstractRoadmapLab;

final class CategoryTreeLab extends AbstractRoadmapLab
{
    protected string $key = 'category-tree';
    protected string $title = "Category tree";
    protected string $category = "Level 1 · Foundation";
    protected string $level = 'Level 1';
    protected string $summary = "parent/child/cycle";
    protected string $problem = "parent/child/cycle";
    protected string $invariant = "Invariant: tree invariant, recursive query";
    protected string $failure = "Baseline không xử lý đầy đủ: parent/child/cycle";
    protected string $safeMechanism = "Áp dụng tree invariant, recursive query để bảo vệ invariant và làm failure có evidence quan sát được.";
}
