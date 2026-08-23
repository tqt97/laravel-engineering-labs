<?php

namespace App\Labs\Level4;

use App\Labs\Support\AbstractRoadmapLab;

final class BffChoWebMobileLab extends AbstractRoadmapLab
{
    protected string $key = 'bff-cho-web-mobile';
    protected string $title = "BFF cho web/mobile";
    protected string $category = "Level 4 · Architecture";
    protected string $level = 'Level 4';
    protected string $summary = "payload/use case khác nhau";
    protected string $problem = "payload/use case khác nhau";
    protected string $invariant = "Invariant: API composition, boundary";
    protected string $failure = "Baseline không xử lý đầy đủ: payload/use case khác nhau";
    protected string $safeMechanism = "Áp dụng API composition, boundary để bảo vệ invariant và làm failure có evidence quan sát được.";
}
