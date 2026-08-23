<?php
namespace App\Labs\Promotion;
final readonly class PromotionContext { public function __construct(public int $subtotal,public bool $vip,public ?string $coupon) {} }
interface PromotionRule { public function discount(PromotionContext $c,int $currentTotal): int; }
final class VipRule implements PromotionRule { public function discount(PromotionContext $c,int $currentTotal): int { return $c->vip ? intdiv($currentTotal*10,100) : 0; } }
final class CouponRule implements PromotionRule { public function discount(PromotionContext $c,int $currentTotal): int { return $c->coupon==='SAVE100' ? min(10000,$currentTotal) : 0; } }
final class PromotionEngine { public function __construct(private array $rules) {} public function total(PromotionContext $c): int { $total=$c->subtotal; foreach($this->rules as $r) $total=max(0,$total-$r->discount($c,$total)); return $total; } }
