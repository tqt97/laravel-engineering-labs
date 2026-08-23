<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class CreditNoteLab extends AbstractRoadmapLab
{
    protected string $key = 'credit-note';
    protected string $title = "Credit note";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "sửa invoice không mutate lịch sử";
    protected string $problem = "sửa invoice không mutate lịch sử";
    protected string $invariant = "Invariant: immutable accounting document";
    protected string $failure = "Baseline không xử lý đầy đủ: sửa invoice không mutate lịch sử";
    protected string $safeMechanism = "Áp dụng immutable accounting document để bảo vệ invariant và làm failure có evidence quan sát được.";
}
