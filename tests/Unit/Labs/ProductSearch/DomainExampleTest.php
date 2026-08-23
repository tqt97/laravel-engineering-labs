<?php
namespace Tests\Unit\Labs\ProductSearch;
use App\Labs\ProductSearch\ProductSpecification;
use App\Labs\ProductSearch\PriceRangeSpec;
use App\Labs\ProductSearch\StatusSpec;
use App\Labs\ProductSearch\ProductSearchBuilder;
use PHPUnit\Framework\TestCase;
final class DomainExampleTest extends TestCase {
 public function test_domain_invariant(): void { $b=(new ProductSearchBuilder())->where(new PriceRangeSpec(100,200))->where(new StatusSpec('active')); $r=$b->filter([['id'=>1,'price'=>150,'status'=>'active'],['id'=>2,'price'=>250,'status'=>'active']]); $this->assertCount(1,$r); }
}
