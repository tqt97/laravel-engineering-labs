<?php

namespace App\Labs\Domains\Marketplace;

use App\Labs\Support\AbstractRoadmapLab;

final class EscrowReleaseLab extends AbstractRoadmapLab
{
    protected string $key = 'escrow-release';
    protected string $title = "Escrow Release";
    protected string $category = 'Domain · Marketplace · Level 3';
    protected string $level = 'Domain Level 3';
    protected string $summary = "Ti\u1ec1n gi\u1eef l\u1ea1i \u0111\u1ebfn khi giao h\u00e0ng/\u0111\u1ee7 \u0111i\u1ec1u ki\u1ec7n";
    protected string $problem = "Ti\u1ec1n gi\u1eef l\u1ea1i \u0111\u1ebfn khi giao h\u00e0ng/\u0111\u1ee7 \u0111i\u1ec1u ki\u1ec7n";
    protected string $invariant = "Release/refund kh\u00f4ng \u0111\u01b0\u1ee3c v\u01b0\u1ee3t escrow balance";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: Release/refund kh\u00f4ng \u0111\u01b0\u1ee3c v\u01b0\u1ee3t escrow balance";
    protected string $safeMechanism = "Baseline c\u1ed1 t\u00ecnh gi\u1eef implementation tr\u1ef1c ti\u1ebfp \u0111\u1ec3 quan s\u00e1t failure pressure.";
}
