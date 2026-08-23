<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class VirusScanQuarantineLab extends AbstractRoadmapLab
{
    protected string $key = 'virus-scan-quarantine';
    protected string $title = "Virus scan quarantine";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "file chưa an toàn không public";
    protected string $problem = "file chưa an toàn không public";
    protected string $invariant = "Invariant: State, Adapter, quarantine";
    protected string $failure = "Baseline không xử lý đầy đủ: file chưa an toàn không public";
    protected string $safeMechanism = "Áp dụng State, Adapter, quarantine để bảo vệ invariant và làm failure có evidence quan sát được.";
}
