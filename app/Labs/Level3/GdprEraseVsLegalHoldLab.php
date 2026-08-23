<?php

namespace App\Labs\Level3;

use App\Labs\Support\AbstractRoadmapLab;

final class GdprEraseVsLegalHoldLab extends AbstractRoadmapLab
{
    protected string $key = 'gdpr-erase-vs-legal-hold';
    protected string $title = "GDPR erase vs legal hold";
    protected string $category = "Level 3 · Reliability";
    protected string $level = 'Level 3';
    protected string $summary = "delete nhưng phải giữ chứng từ";
    protected string $problem = "delete nhưng phải giữ chứng từ";
    protected string $invariant = "Invariant: retention policy, anonymization";
    protected string $failure = "Baseline không xử lý đầy đủ: delete nhưng phải giữ chứng từ";
    protected string $safeMechanism = "Áp dụng retention policy, anonymization để bảo vệ invariant và làm failure có evidence quan sát được.";
}
