<?php
namespace Tests\Unit\Labs\ShippingFee;
use App\Labs\ShippingFee\Shipment;
use App\Labs\ShippingFee\Quote;
use App\Labs\ShippingFee\ShippingCalculator;
use App\Labs\ShippingFee\GhnCalculator;
use App\Labs\ShippingFee\GhtkCalculator;
use App\Labs\ShippingFee\CheapestAllowedPolicy;
use PHPUnit\Framework\TestCase;
final class DomainExampleTest extends TestCase {
 public function test_domain_invariant(): void { $p=new CheapestAllowedPolicy(); $q=$p->choose(new Shipment(1000,false),[new GhnCalculator(),new GhtkCalculator()]); $this->assertSame('ghtk',$q->provider); }
}
