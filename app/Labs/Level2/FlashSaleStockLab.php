<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class FlashSaleStockLab extends AbstractRoadmapLab
{
    protected string $key = 'flash-sale-stock';
    protected string $title = "Flash sale stock";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "hàng ít/request lớn";
    protected string $problem = "hàng ít/request lớn";
    protected string $invariant = "Invariant: atomic update, lock, contention";
    protected string $failure = "Baseline không xử lý đầy đủ: hàng ít/request lớn";
    protected string $safeMechanism = "Áp dụng atomic update, lock, contention để bảo vệ invariant và làm failure có evidence quan sát được.";
}
