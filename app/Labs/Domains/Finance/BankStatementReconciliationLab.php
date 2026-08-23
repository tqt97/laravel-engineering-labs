<?php

namespace App\Labs\Domains\Finance;

use App\Labs\Support\AbstractRoadmapLab;

final class BankStatementReconciliationLab extends AbstractRoadmapLab
{
    protected string $key = 'bank-statement-reconciliation';
    protected string $title = "Bank Reconciliation";
    protected string $category = 'Domain · Finance · Level 3';
    protected string $level = 'Domain Level 3';
    protected string $summary = "\u0110\u1ed1i so\u00e1t giao d\u1ecbch ng\u00e2n h\u00e0ng v\u1edbi payment n\u1ed9i b\u1ed9";
    protected string $problem = "\u0110\u1ed1i so\u00e1t giao d\u1ecbch ng\u00e2n h\u00e0ng v\u1edbi payment n\u1ed9i b\u1ed9";
    protected string $invariant = "Match c\u00f3 evidence; unmatched kh\u00f4ng b\u1ecb t\u1ef1 \u0111\u1ed9ng b\u1ecf qua";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: Match c\u00f3 evidence; unmatched kh\u00f4ng b\u1ecb t\u1ef1 \u0111\u1ed9ng b\u1ecf qua";
    protected string $safeMechanism = "Baseline c\u1ed1 t\u00ecnh gi\u1eef implementation tr\u1ef1c ti\u1ebfp \u0111\u1ec3 quan s\u00e1t failure pressure.";
}
