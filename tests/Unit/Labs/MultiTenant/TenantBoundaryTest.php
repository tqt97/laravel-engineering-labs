<?php
namespace Tests\Unit\Labs\MultiTenant; use App\Labs\MultiTenant\TenantBoundary; use PHPUnit\Framework\TestCase;
final class TenantBoundaryTest extends TestCase { public function test_cross_tenant_access_is_rejected(): void { $this->expectException(\DomainException::class); (new TenantBoundary())->assertSameTenant(1,2); } }
