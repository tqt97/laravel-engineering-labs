<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class StoreCreditLab extends AbstractRoadmapLab
{
    protected string $key = 'store-credit';
    protected string $title = "Store credit";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "credit/debit/audit";
    protected string $problem = "credit/debit/audit";
    protected string $invariant = "Invariant: append-only ledger, reconciliation";
    protected string $failure = "Baseline không xử lý đầy đủ: credit/debit/audit";
    protected string $safeMechanism = "Áp dụng append-only ledger, reconciliation để bảo vệ invariant và làm failure có evidence quan sát được.";
}
