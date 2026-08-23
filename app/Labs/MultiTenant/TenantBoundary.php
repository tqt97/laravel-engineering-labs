<?php
namespace App\Labs\MultiTenant;
final class TenantBoundary { public function assertSameTenant(int $actorTenantId,int $resourceTenantId): void { if ($actorTenantId!==$resourceTenantId) throw new \DomainException('Cross-tenant access denied.'); } public function compositeKey(int $tenantId,string $code): string { return $tenantId.':'.$code; } }
