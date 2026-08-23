<?php

namespace App\Labs\Domains\Ecommerce;

use App\Labs\Support\AbstractRoadmapLab;

final class OrderSplitFulfillmentLab extends AbstractRoadmapLab
{
    protected string $key = 'order-split-fulfillment';
    protected string $title = "Order Split Fulfillment";
    protected string $category = 'Domain · Ecommerce · Level 3';
    protected string $level = 'Domain Level 3';
    protected string $summary = "M\u1ed9t \u0111\u01a1n ph\u1ea3i t\u00e1ch giao t\u1eeb nhi\u1ec1u kho";
    protected string $problem = "M\u1ed9t \u0111\u01a1n ph\u1ea3i t\u00e1ch giao t\u1eeb nhi\u1ec1u kho";
    protected string $invariant = "T\u1ed5ng quantity fulfillment ph\u1ea3i b\u1eb1ng quantity order line v\u00e0 kh\u00f4ng double ship";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: T\u1ed5ng quantity fulfillment ph\u1ea3i b\u1eb1ng quantity order line v\u00e0 kh\u00f4ng double ship";
    protected string $safeMechanism = "Baseline c\u1ed1 t\u00ecnh gi\u1eef implementation tr\u1ef1c ti\u1ebfp \u0111\u1ec3 quan s\u00e1t failure pressure.";
}
