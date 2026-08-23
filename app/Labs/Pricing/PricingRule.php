<?php

declare(strict_types=1);

namespace App\Labs\Pricing;

interface PricingRule { public function apply(Money $current, Cart $cart): Money; }
