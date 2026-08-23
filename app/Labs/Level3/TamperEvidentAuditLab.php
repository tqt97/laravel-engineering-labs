<?php

namespace App\Labs\Level3;

use App\Labs\Support\AbstractRoadmapLab;

final class TamperEvidentAuditLab extends AbstractRoadmapLab
{
    protected string $key = 'tamper-evident-audit';
    protected string $title = "Tamper-evident audit";
    protected string $category = "Level 3 · Reliability";
    protected string $level = 'Level 3';
    protected string $summary = "audit record bị sửa";
    protected string $problem = "audit record bị sửa";
    protected string $invariant = "Invariant: hash chain, append-only policy";
    protected string $failure = "Baseline không xử lý đầy đủ: audit record bị sửa";
    protected string $safeMechanism = "Áp dụng hash chain, append-only policy để bảo vệ invariant và làm failure có evidence quan sát được.";
}
