<?php
namespace Tests\Unit\Labs\PlanRateLimit;
use App\Labs\PlanRateLimit\Limit;
use App\Labs\PlanRateLimit\PlanLimitPolicy;
use App\Labs\PlanRateLimit\MemoryWindowLimiter;
use PHPUnit\Framework\TestCase;
final class DomainExampleTest extends TestCase {
 public function test_domain_invariant(): void { $l=new MemoryWindowLimiter(); $limit=new Limit(2,60); $this->assertTrue($l->allow('u', $limit, 100)); $this->assertTrue($l->allow('u', $limit, 101)); $this->assertFalse($l->allow('u', $limit, 102)); }
}
