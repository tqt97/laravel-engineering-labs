<?php

declare(strict_types=1);

namespace App\Labs\Pricing;

final class PricingEngine { public function __construct(private array $rules) {} public function price(Cart $cart): Money { $money=new Money($cart->subtotalMinor); foreach($this->rules as $rule){ $money=$rule->apply($money,$cart);} return $money; } }
