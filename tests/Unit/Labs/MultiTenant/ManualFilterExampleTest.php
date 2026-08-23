<?php

namespace Tests\Unit\Labs\MultiTenant;

use App\Labs\MultiTenant\ManualFilterExample;
use PHPUnit\Framework\TestCase;

final class ManualFilterExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new ManualFilterExample())->scope(['tenant_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Manual filter', $result['phase']);
    }
}
