<?php

namespace Tests\Unit\Labs\MultiTenant;

use App\Labs\MultiTenant\TenantScopeExample;
use PHPUnit\Framework\TestCase;

final class TenantScopeExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new TenantScopeExample())->scope(['tenant_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Tenant scope', $result['phase']);
    }
}
