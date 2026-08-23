<?php
namespace Tests\Unit\Labs\ApiRetry;
use App\Labs\ApiRetry\ExternalClient;
use App\Labs\ApiRetry\CircuitBreakerClient;
use PHPUnit\Framework\TestCase;
final class DomainExampleTest extends TestCase {
 public function test_domain_invariant(): void { $failing=new class implements ExternalClient { public function call(): string{throw new \RuntimeException('down');}}; $c=new CircuitBreakerClient($failing,2); try{$c->call();}catch(\RuntimeException){} try{$c->call();}catch(\RuntimeException){} $this->assertTrue($c->isOpen()); }
}
