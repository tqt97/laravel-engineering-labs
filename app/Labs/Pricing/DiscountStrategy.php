<?php

declare(strict_types=1);

namespace App\Labs\Pricing;

interface DiscountStrategy { public function discount(Cart $cart): int; }
