<?php

namespace App\Labs\Domains\Logistics;

use App\Labs\Support\AbstractRoadmapLab;

final class DeliverySlotCapacityLab extends AbstractRoadmapLab
{
    protected string $key = 'delivery-slot-capacity';
    protected string $title = "Delivery Slot Capacity";
    protected string $category = 'Domain · Logistics · Level 2';
    protected string $level = 'Domain Level 2';
    protected string $summary = "M\u1ed7i khung gi\u1edd giao c\u00f3 gi\u1edbi h\u1ea1n capacity";
    protected string $problem = "M\u1ed7i khung gi\u1edd giao c\u00f3 gi\u1edbi h\u1ea1n capacity";
    protected string $invariant = "Confirmed reservations kh\u00f4ng v\u01b0\u1ee3t slot capacity";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: Confirmed reservations kh\u00f4ng v\u01b0\u1ee3t slot capacity";
    protected string $safeMechanism = "atomic capacity reservation + expiry";
}
