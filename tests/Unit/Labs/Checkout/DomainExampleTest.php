<?php
namespace Tests\Unit\Labs\Checkout;
use App\Labs\Checkout\CartSnapshot;
use App\Labs\Checkout\CheckoutResult;
use App\Labs\Checkout\PaymentPort;
use App\Labs\Checkout\CheckoutService;
use PHPUnit\Framework\TestCase;
final class DomainExampleTest extends TestCase {
 public function test_domain_invariant(): void { $p=new class implements PaymentPort { public int $calls=0; public function charge(string $orderId,int $amount): void{$this->calls++;}}; $s=new CheckoutService($p); $c=new CartSnapshot('c1',1000,[]); $s->checkout($c); $s->checkout($c); $this->assertSame(1,$p->calls); }
}
