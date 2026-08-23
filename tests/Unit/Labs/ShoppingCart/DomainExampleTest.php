<?php
namespace Tests\Unit\Labs\ShoppingCart;
use App\Labs\ShoppingCart\CartState;
use App\Labs\ShoppingCart\Cart;
use PHPUnit\Framework\TestCase;
final class DomainExampleTest extends TestCase {
 public function test_domain_invariant(): void { $c=new Cart(); $c->add('SKU',1000,2); $this->assertSame(2000,$c->checkout()); $this->expectException(\DomainException::class); $c->add('X',100,1); }
}
