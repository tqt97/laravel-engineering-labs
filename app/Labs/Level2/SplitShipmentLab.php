<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class SplitShipmentLab extends AbstractRoadmapLab
{
    protected string $key = 'split-shipment';
    protected string $title = "Split shipment";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "một order nhiều shipment";
    protected string $problem = "một order nhiều shipment";
    protected string $invariant = "Invariant: aggregate decomposition, state";
    protected string $failure = "Baseline không xử lý đầy đủ: một order nhiều shipment";
    protected string $safeMechanism = "Áp dụng aggregate decomposition, state để bảo vệ invariant và làm failure có evidence quan sát được.";
}
