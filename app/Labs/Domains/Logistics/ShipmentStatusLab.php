<?php

namespace App\Labs\Domains\Logistics;

use App\Labs\Support\AbstractRoadmapLab;

final class ShipmentStatusLab extends AbstractRoadmapLab
{
    protected string $key = 'shipment-status';
    protected string $title = "Shipment Status Timeline";
    protected string $category = 'Domain · Logistics · Level 1';
    protected string $level = 'Domain Level 1';
    protected string $summary = "Theo d\u00f5i tr\u1ea1ng th\u00e1i giao h\u00e0ng t\u1eeb nhi\u1ec1u carrier";
    protected string $problem = "Theo d\u00f5i tr\u1ea1ng th\u00e1i giao h\u00e0ng t\u1eeb nhi\u1ec1u carrier";
    protected string $invariant = "State kh\u00f4ng l\u00f9i v\u00f4 l\u00fd v\u00e0 raw carrier event v\u1eabn \u0111\u01b0\u1ee3c gi\u1eef";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: State kh\u00f4ng l\u00f9i v\u00f4 l\u00fd v\u00e0 raw carrier event v\u1eabn \u0111\u01b0\u1ee3c gi\u1eef";
    protected string $safeMechanism = "Baseline c\u1ed1 t\u00ecnh gi\u1eef implementation tr\u1ef1c ti\u1ebfp \u0111\u1ec3 quan s\u00e1t failure pressure.";
}
