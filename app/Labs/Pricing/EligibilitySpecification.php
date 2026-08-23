<?php

declare(strict_types=1);

namespace App\Labs\Pricing;

final class EligibilitySpecification { public function isSatisfiedBy(Cart $cart): bool { return $cart->subtotalMinor >= 10000; } }
