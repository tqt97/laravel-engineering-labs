<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class PerTenantInvoiceNumberLab extends AbstractRoadmapLab
{
    protected string $key = 'per-tenant-invoice-number';
    protected string $title = "Per-tenant invoice number";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "unique theo tenant/year";
    protected string $problem = "unique theo tenant/year";
    protected string $invariant = "Invariant: sequence, composite unique";
    protected string $failure = "Baseline không xử lý đầy đủ: unique theo tenant/year";
    protected string $safeMechanism = "Áp dụng sequence, composite unique để bảo vệ invariant và làm failure có evidence quan sát được.";
}
