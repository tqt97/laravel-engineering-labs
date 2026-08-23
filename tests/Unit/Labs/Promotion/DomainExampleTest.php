<?php
namespace Tests\Unit\Labs\Promotion;
use App\Labs\Promotion\PromotionContext;
use App\Labs\Promotion\PromotionRule;
use App\Labs\Promotion\VipRule;
use App\Labs\Promotion\CouponRule;
use App\Labs\Promotion\PromotionEngine;
use PHPUnit\Framework\TestCase;
final class DomainExampleTest extends TestCase {
 public function test_domain_invariant(): void { $e=new PromotionEngine([new VipRule(),new CouponRule()]); $this->assertSame(80000,$e->total(new PromotionContext(100000,true,'SAVE100'))); }
}
