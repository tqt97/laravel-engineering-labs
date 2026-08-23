<?php

namespace App\Labs\Domains\Logistics;

use App\Labs\Support\AbstractRoadmapLab;

final class ProofOfDeliveryLab extends AbstractRoadmapLab
{
    protected string $key = 'proof-of-delivery';
    protected string $title = "Proof Of Delivery";
    protected string $category = 'Domain · Logistics · Level 2';
    protected string $level = 'Domain Level 2';
    protected string $summary = "\u1ea2nh/ch\u1eef k\u00fd giao h\u00e0ng ph\u1ea3i g\u1eafn \u0111\u00fang shipment";
    protected string $problem = "\u1ea2nh/ch\u1eef k\u00fd giao h\u00e0ng ph\u1ea3i g\u1eafn \u0111\u00fang shipment";
    protected string $invariant = "Proof immutable, c\u00f3 actor/time/hash v\u00e0 kh\u00f4ng overwrite";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: Proof immutable, c\u00f3 actor/time/hash v\u00e0 kh\u00f4ng overwrite";
    protected string $safeMechanism = "immutable evidence record + object storage reference";
}
