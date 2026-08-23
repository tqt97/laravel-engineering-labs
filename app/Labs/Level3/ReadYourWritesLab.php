<?php

namespace App\Labs\Level3;

use App\Labs\Support\AbstractRoadmapLab;

final class ReadYourWritesLab extends AbstractRoadmapLab
{
    protected string $key = 'read-your-writes';
    protected string $title = "Read-your-writes";
    protected string $category = "Level 3 · Reliability";
    protected string $level = 'Level 3';
    protected string $summary = "replica lag sau update";
    protected string $problem = "replica lag sau update";
    protected string $invariant = "Invariant: primary stickiness, consistency policy";
    protected string $failure = "Baseline không xử lý đầy đủ: replica lag sau update";
    protected string $safeMechanism = "Áp dụng primary stickiness, consistency policy để bảo vệ invariant và làm failure có evidence quan sát được.";
}
