<?php

namespace App\Labs\Level1;

use App\Labs\Support\AbstractRoadmapLab;

final class TaggingBaiVietLab extends AbstractRoadmapLab
{
    protected string $key = 'tagging-bai-viet';
    protected string $title = "Tagging bài viết";
    protected string $category = "Level 1 · Foundation";
    protected string $level = 'Level 1';
    protected string $summary = "duplicate pivot/tag normalization";
    protected string $problem = "duplicate pivot/tag normalization";
    protected string $invariant = "Invariant: many-to-many, unique pivot";
    protected string $failure = "Baseline không xử lý đầy đủ: duplicate pivot/tag normalization";
    protected string $safeMechanism = "Áp dụng many-to-many, unique pivot để bảo vệ invariant và làm failure có evidence quan sát được.";
}
