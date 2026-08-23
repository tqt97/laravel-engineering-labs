<?php

declare(strict_types=1);

namespace App\Labs\Pricing;

final readonly class PricingBreakdown { public function __construct(public int $subtotalMinor, public int $discountMinor, public int $totalMinor, public array $appliedRules=[]) {} }
