<?php

declare(strict_types=1);

namespace App\Labs\Pricing;

final class VipDiscount implements DiscountStrategy { public function discount(Cart $cart): int { return $cart->vip ? intdiv($cart->subtotalMinor*10,100) : 0; } }
